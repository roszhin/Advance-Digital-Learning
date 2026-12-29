<?php
/**
 * AI-Powered Learning Effectiveness Analysis Module
 * 
 * Analyzes course reviews using rule-based NLP to generate actionable insights.
 * Performs keyword extraction, frequency analysis, sentiment scoring,
 * and natural-language summary generation.
 * 
 * @future-ai This entire module is designed for easy LLM replacement.
 * Replace the analyzeReviews() function body with an API call to:
 *   - OpenAI GPT-4 / GPT-3.5
 *   - Google Gemini
 *   - Ollama (local)
 *   - Any LLM that accepts JSON input and returns structured JSON.
 * 
 * Example LLM prompt:
 *   "Analyze these {N} course reviews (provided as JSON). Generate:
 *    1. positive_highlights (array of natural language insights)
 *    2. common_complaints (array)
 *    3. requested_improvements (array)
 *    4. sentiment breakdown (positive/neutral/negative percentages)
 *    5. top_problems with frequency counts
 *    6. top_appreciated features with counts
 *    7. actionable recommendations for faculty/admin
 *    8. overall_effectiveness_score (0-100)
 *    9. keyword_clusters (grouped related terms)"
 */

/**
 * Main analysis function — entry point for the AI module
 * 
 * @param PDO $conn Database connection
 * @param array $filters Optional filters: course_id, faculty_id, date_from, date_to
 * @return array Structured analysis results
 * 
 * @future-ai Replace this function body with LLM API call
 */
function analyzeReviews($conn, $filters = []) {
    // Build query with optional filters
    $where = [];
    $params = [];
    
    if (!empty($filters['course_id'])) {
        $where[] = "r.course_id = ?";
        $params[] = $filters['course_id'];
    }
    if (!empty($filters['faculty_id'])) {
        $where[] = "r.faculty_id = ?";
        $params[] = $filters['faculty_id'];
    }
    if (!empty($filters['date_from'])) {
        $where[] = "r.review_date >= ?";
        $params[] = $filters['date_from'];
    }
    if (!empty($filters['date_to'])) {
        $where[] = "r.review_date <= ?";
        $params[] = $filters['date_to'] . ' 23:59:59';
    }
    if (!empty($filters['department'])) {
        $where[] = "u.department = ?";
        $params[] = $filters['department'];
    }
    
    $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
    
    $query = "SELECT r.*, c.title as course_title, u.name as student_name, f.name as faculty_name
              FROM course_reviews r 
              LEFT JOIN courses c ON r.course_id = c.id 
              LEFT JOIN users u ON r.student_id = u.id
              LEFT JOIN users f ON r.faculty_id = f.id
              $whereClause
              ORDER BY r.review_date DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Default empty-state return
    if (empty($reviews)) {
        return getEmptyAnalysis();
    }
    
    $total = count($reviews);
    
    // ── Aggregate Metrics ──
    $ratings = array_column($reviews, 'rating');
    $avg_rating = round(array_sum($ratings) / $total, 1);
    
    // Rating distribution
    $rating_dist = array_count_values($ratings);
    for ($i = 1; $i <= 5; $i++) { if (!isset($rating_dist[$i])) $rating_dist[$i] = 0; }
    ksort($rating_dist);
    
    // Experience distribution
    $exp_dist = [];
    foreach ($reviews as $r) {
        $exp_dist[$r['experience']] = ($exp_dist[$r['experience']] ?? 0) + 1;
    }
    
    // Recommendation distribution
    $rec_dist = ['Yes' => 0, 'Maybe' => 0, 'No' => 0];
    foreach ($reviews as $r) {
        if (isset($rec_dist[$r['recommendation']])) {
            $rec_dist[$r['recommendation']]++;
        }
    }
    $rec_pct = round(($rec_dist['Yes'] / $total) * 100);
    
    // ── Improvement Area Frequency ──
    $area_freq = [];
    foreach ($reviews as $r) {
        $areas = json_decode($r['improvement_areas'], true);
        if (is_array($areas)) {
            foreach ($areas as $area) {
                $area_freq[$area] = ($area_freq[$area] ?? 0) + 1;
            }
        }
    }
    arsort($area_freq);
    
    // ── Keyword Extraction from free-text fields ──
    $positive_keywords = extractKeywords(array_column($reviews, 'liked_most'));
    $negative_keywords = extractKeywords(array_column($reviews, 'learning_difficulty'));
    $suggestion_keywords = extractKeywords(array_filter(array_column($reviews, 'additional_feedback')));
    
    // ── Sentiment Analysis ──
    $sentiment = calculateSentiment($ratings, $rec_dist, $total);
    
    // ── Natural Language Summaries ──
    $positive_highlights = generatePositiveHighlights($positive_keywords, $avg_rating, $rec_pct, $total);
    $common_complaints = generateComplaints($negative_keywords, $area_freq, $total);
    $requested_improvements = generateImprovements($area_freq, $suggestion_keywords, $total);
    $recommendations = generateRecommendations($area_freq, $negative_keywords, $avg_rating, $rec_pct, $total);
    
    // ── Top Problems ──
    $top_problems = [];
    foreach (array_slice($area_freq, 0, 10, true) as $k => $v) {
        $top_problems[] = ['name' => $k, 'count' => $v, 'percentage' => round(($v / $total) * 100)];
    }
    
    // ── Top Appreciated Features ──
    $top_appreciated = [];
    foreach (array_slice($positive_keywords, 0, 10, true) as $k => $v) {
        $top_appreciated[] = ['name' => ucfirst($k), 'count' => $v, 'percentage' => round(($v / $total) * 100)];
    }
    
    // ── Effectiveness Score (0-100) ──
    $effectiveness = calculateEffectiveness($avg_rating, $rec_pct, $sentiment);
    
    // ── Keyword Clusters ──
    $keyword_clusters = clusterKeywords($positive_keywords, $negative_keywords);
    
    return [
        'total_reviews'          => $total,
        'avg_rating'             => $avg_rating,
        'rating_distribution'    => $rating_dist,
        'experience_distribution'=> $exp_dist,
        'recommendation_dist'    => $rec_dist,
        'recommendation_pct'     => $rec_pct,
        'effectiveness_score'    => $effectiveness,
        'positive_highlights'    => $positive_highlights,
        'common_complaints'      => $common_complaints,
        'requested_improvements' => $requested_improvements,
        'recommendations'        => $recommendations,
        'sentiment'              => $sentiment,
        'top_problems'           => $top_problems,
        'top_appreciated'        => $top_appreciated,
        'keyword_clusters'       => $keyword_clusters,
    ];
}

/**
 * Extract meaningful keywords from an array of text strings
 * @future-ai Replace with LLM-based topic extraction
 */
function extractKeywords($texts) {
    $stopwords = ['the','a','an','is','are','was','were','be','been','being','have','has','had',
        'do','does','did','will','would','shall','should','may','might','can','could','i','me',
        'my','we','our','you','your','he','she','it','they','them','this','that','these','those',
        'and','but','or','not','no','so','very','too','also','just','about','above','after',
        'before','during','for','from','in','into','of','on','to','with','as','at','by','up',
        'all','each','every','both','few','more','most','other','some','such','than','then',
        'there','here','when','where','which','while','who','what','how','if','only','own',
        'same','because','its','really','much','many','get','got','make','made','take','took',
        'like','well','good','great','bad','lot','bit','thing','things','way','time','need',
        'want','think','know','course','feel','found','one','two','able','going','went','could',
        'would','should','help','use','used','using','been','being','being'];
    
    $freq = [];
    foreach ($texts as $text) {
        if (empty($text)) continue;
        $text = strtolower(preg_replace('/[^a-zA-Z\s]/', '', $text));
        $words = array_filter(explode(' ', $text), fn($w) => strlen($w) > 2 && !in_array($w, $stopwords));
        
        // Single words
        foreach ($words as $w) {
            $freq[$w] = ($freq[$w] ?? 0) + 1;
        }
        
        // Bigrams (two-word phrases)
        $wordArr = array_values($words);
        for ($i = 0; $i < count($wordArr) - 1; $i++) {
            $bigram = $wordArr[$i] . ' ' . $wordArr[$i + 1];
            $freq[$bigram] = ($freq[$bigram] ?? 0) + 1;
        }
    }
    
    // Filter out low-frequency items
    $freq = array_filter($freq, fn($count) => $count >= 1);
    arsort($freq);
    
    return array_slice($freq, 0, 30, true);
}

/**
 * Calculate sentiment from ratings and recommendations
 * @future-ai Replace with LLM sentiment analysis on actual text
 */
function calculateSentiment($ratings, $rec_dist, $total) {
    $positive = 0; $neutral = 0; $negative = 0;
    foreach ($ratings as $r) {
        if ($r >= 4) $positive++;
        elseif ($r == 3) $neutral++;
        else $negative++;
    }
    return [
        'positive_pct' => round(($positive / $total) * 100),
        'neutral_pct'  => round(($neutral / $total) * 100),
        'negative_pct' => round(($negative / $total) * 100),
        'positive' => $positive,
        'neutral' => $neutral,
        'negative' => $negative,
    ];
}

/**
 * Calculate overall learning effectiveness score (0-100)
 */
function calculateEffectiveness($avg_rating, $rec_pct, $sentiment) {
    $rating_score = ($avg_rating / 5) * 40;       // 40% weight
    $rec_score = ($rec_pct / 100) * 30;            // 30% weight
    $sentiment_score = ($sentiment['positive_pct'] / 100) * 30; // 30% weight
    return round($rating_score + $rec_score + $sentiment_score);
}

/**
 * Generate natural-language positive highlights
 * @future-ai Replace with LLM summarization
 */
function generatePositiveHighlights($keywords, $avg_rating, $rec_pct, $total) {
    $highlights = [];
    
    if ($avg_rating >= 4.5) {
        $highlights[] = "Students are overwhelmingly satisfied with the learning experience, with an exceptional average rating of {$avg_rating}/5.";
    } elseif ($avg_rating >= 4.0) {
        $highlights[] = "The courses have received strong positive feedback with an average satisfaction score of {$avg_rating}/5.";
    } elseif ($avg_rating >= 3.0) {
        $highlights[] = "Student satisfaction is moderate at {$avg_rating}/5, indicating room for improvement.";
    }
    
    if ($rec_pct >= 80) {
        $highlights[] = "{$rec_pct}% of students would recommend these courses to others, indicating high learning value.";
    } elseif ($rec_pct >= 50) {
        $highlights[] = "{$rec_pct}% of students would recommend the courses, showing generally positive learning outcomes.";
    }
    
    $keyword_map = [
        'explanation' => "Students highly appreciated the instructor's explanation style and teaching clarity.",
        'examples'    => "Practical examples were frequently cited as a major strength in the learning process.",
        'interactive' => "The interactive elements of the courses significantly enhanced student engagement.",
        'clear'       => "Course content clarity was a standout feature that students valued greatly.",
        'practical'   => "Hands-on practical sessions were highlighted as key contributors to effective learning.",
        'video'       => "The video content quality received positive feedback from multiple learners.",
        'teaching'    => "The teaching methodology was appreciated by a significant number of students.",
        'organized'   => "Well-organized course structure helped students follow the learning path effectively.",
        'projects'    => "Project-based assignments were valued for providing real-world application experience.",
    ];
    
    foreach ($keyword_map as $kw => $msg) {
        if (isset($keywords[$kw]) && $keywords[$kw] >= max(1, $total * 0.1)) {
            $highlights[] = $msg;
        }
    }
    
    if (empty($highlights)) {
        $highlights[] = "Students have provided mixed feedback. More data is needed for stronger conclusions.";
    }
    
    return array_slice($highlights, 0, 8);
}

/**
 * Generate common complaints from difficulty text and improvement areas
 * @future-ai Replace with LLM complaint extraction
 */
function generateComplaints($neg_keywords, $area_freq, $total) {
    $complaints = [];
    
    $area_map = [
        'Quiz Difficulty'   => "Many students felt the quiz difficulty was significantly higher than the course content level.",
        'Audio Quality'     => "Audio quality was a frequently mentioned concern, potentially affecting comprehension.",
        'Video Quality'     => "Video quality issues were reported, which may impact the learning experience.",
        'Course Duration'   => "Course duration was flagged as a concern — it may be too long or too short.",
        'Technical Problems' => "Technical problems were reported by several students, hindering their learning progress.",
        'Website Interface' => "The website interface received criticism, suggesting usability improvements are needed.",
        'Course Content'    => "Course content was identified as needing revision or expansion by multiple students.",
        'Teaching Method'   => "The teaching methodology may need adjustment based on student feedback patterns.",
    ];
    
    foreach ($area_map as $area => $msg) {
        if (isset($area_freq[$area]) && $area_freq[$area] >= max(1, $total * 0.1)) {
            $pct = round(($area_freq[$area] / $total) * 100);
            $complaints[] = $msg . " (Mentioned by {$pct}% of students)";
        }
    }
    
    // Check negative keywords for additional complaints
    $neg_map = [
        'confusing'  => "Some students found certain topics confusing and hard to follow.",
        'fast'       => "The pace of instruction was considered too fast by some learners.",
        'slow'       => "Some students felt the learning pace was unnecessarily slow.",
        'boring'     => "Engagement issues were detected — some content may need to be made more interactive.",
        'difficult'  => "General difficulty level was a concern for a subset of students.",
        'outdated'   => "Some course material may be outdated and needs refreshing.",
    ];
    
    foreach ($neg_map as $kw => $msg) {
        if (isset($neg_keywords[$kw]) && $neg_keywords[$kw] >= max(1, $total * 0.15)) {
            $complaints[] = $msg;
        }
    }
    
    if (empty($complaints)) {
        if (!empty($area_freq)) {
            $top = array_key_first($area_freq);
            $complaints[] = "The most commonly flagged area for improvement is '{$top}'.";
        } else {
            $complaints[] = "No significant widespread complaints detected at this time.";
        }
    }
    
    return array_slice($complaints, 0, 8);
}

/**
 * Generate improvement suggestions from area frequencies and keyword analysis
 * @future-ai Replace with LLM-generated improvement suggestions
 */
function generateImprovements($area_freq, $suggestion_kw, $total) {
    $improvements = [];
    
    $imp_map = [
        'Need More Practical Sessions' => "The majority of students requested more practical, hands-on sessions to reinforce theoretical concepts.",
        'Need More Real-world Examples' => "Students expressed a strong desire for more real-world examples and case studies.",
        'Projects'        => "Adding more project-based learning opportunities was frequently suggested.",
        'Notes'           => "Many learners requested downloadable study notes and reference materials.",
        'Examples'        => "Additional worked examples would help bridge the gap between theory and application.",
        'Assignments'     => "More varied and challenging assignments were requested to deepen understanding.",
        'Course Content'  => "Course content enrichment and expansion is a top student request.",
    ];
    
    foreach ($imp_map as $area => $msg) {
        if (isset($area_freq[$area]) && $area_freq[$area] >= 1) {
            $improvements[] = $msg;
        }
    }
    
    if (empty($improvements)) {
        $improvements[] = "General improvements to content engagement and interactivity are recommended.";
    }
    
    return array_slice($improvements, 0, 8);
}

/**
 * Generate actionable recommendations for admins and faculty
 * @future-ai Replace with LLM-generated strategic recommendations
 */
function generateRecommendations($area_freq, $neg_kw, $avg_rating, $rec_pct, $total) {
    $recs = [];
    
    if (isset($area_freq['Quiz Difficulty'])) {
        $recs[] = "Introduce practice quizzes or review sessions before the final assessment to bridge the difficulty gap.";
    }
    if (isset($area_freq['Audio Quality']) || isset($area_freq['Video Quality'])) {
        $recs[] = "Invest in better recording equipment and post-production quality checks for multimedia content.";
    }
    if (isset($area_freq['Need More Practical Sessions']) || isset($area_freq['Need More Real-world Examples'])) {
        $recs[] = "Integrate mini-projects and real-world case studies at the end of each module.";
    }
    if (isset($area_freq['Notes'])) {
        $recs[] = "Provide downloadable PDF notes, cheat sheets, and quick-reference guides for each module.";
    }
    if ($avg_rating < 3.5) {
        $recs[] = "Urgently review course content and teaching methodology — satisfaction scores indicate significant issues.";
    }
    if ($rec_pct < 50) {
        $recs[] = "Low recommendation rate ({$rec_pct}%) suggests fundamental improvements are needed in course design.";
    }
    if (isset($area_freq['Technical Problems'])) {
        $recs[] = "Prioritize fixing reported technical issues to ensure uninterrupted learning experiences.";
    }
    
    $recs[] = "Regularly monitor the Learning Effectiveness Analytics dashboard to track improvement trends.";
    
    return array_slice($recs, 0, 8);
}

/**
 * Group related keywords into thematic clusters
 * @future-ai Replace with LLM topic modeling / clustering
 */
function clusterKeywords($pos_kw, $neg_kw) {
    $clusters = [
        'Teaching Quality' => ['explanation', 'teaching', 'instructor', 'clear', 'method', 'style', 'approach'],
        'Content Quality'  => ['content', 'material', 'information', 'topics', 'curriculum', 'organized', 'structure'],
        'Practical Learning' => ['practical', 'examples', 'projects', 'hands', 'real', 'application', 'exercises'],
        'Media Quality'    => ['video', 'audio', 'visual', 'recording', 'quality', 'production'],
        'Assessment'       => ['quiz', 'test', 'exam', 'assignment', 'assessment', 'evaluation', 'difficult'],
        'Resources'        => ['notes', 'download', 'reference', 'material', 'resource', 'pdf'],
        'Platform'         => ['website', 'interface', 'navigation', 'technical', 'platform', 'ui', 'design'],
    ];
    
    $result = [];
    foreach ($clusters as $name => $terms) {
        $count = 0;
        foreach ($terms as $t) {
            $count += ($pos_kw[$t] ?? 0) + ($neg_kw[$t] ?? 0);
        }
        if ($count > 0) {
            $result[] = ['cluster' => $name, 'mentions' => $count];
        }
    }
    
    usort($result, fn($a, $b) => $b['mentions'] - $a['mentions']);
    return $result;
}

/**
 * Default return structure when no reviews exist
 */
function getEmptyAnalysis() {
    return [
        'total_reviews'          => 0,
        'avg_rating'             => 0,
        'rating_distribution'    => [1=>0,2=>0,3=>0,4=>0,5=>0],
        'experience_distribution'=> [],
        'recommendation_dist'    => ['Yes'=>0,'Maybe'=>0,'No'=>0],
        'recommendation_pct'     => 0,
        'effectiveness_score'    => 0,
        'positive_highlights'    => ["No reviews available yet. Insights will appear once students submit feedback."],
        'common_complaints'      => ["No data available to analyze."],
        'requested_improvements' => ["Collect more feedback to generate improvement suggestions."],
        'recommendations'        => ["Start collecting student feedback to generate AI-powered insights."],
        'sentiment'              => ['positive_pct'=>0,'neutral_pct'=>0,'negative_pct'=>0,'positive'=>0,'neutral'=>0,'negative'=>0],
        'top_problems'           => [],
        'top_appreciated'        => [],
        'keyword_clusters'       => [],
    ];
}
