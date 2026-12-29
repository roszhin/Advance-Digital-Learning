<?php
/**
 * Video Helper - Metadata Extraction, Database Syncing, and Formatting
 *
 * Provides utilities to:
 * - Detect ffprobe binary if configured on the server
 * - Extract exact video duration from media files via ffprobe or native ISO BMFF/MP4 parsing
 * - Format video duration into clean human-readable strings
 * - Sync local video durations with the database
 */

class VideoMetadataHelper {

    /**
     * Locate ffprobe binary if available in PATH or common directories
     */
    public static function findFfprobeBinary(): ?string {
        static $cachedPath = null;
        if ($cachedPath !== null) {
            return $cachedPath ?: null;
        }

        // 1. Check system PATH
        $isWindows = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN');
        $cmd = $isWindows ? 'where.exe ffprobe 2>nul' : 'which ffprobe 2>/dev/null';
        $out = @shell_exec($cmd);
        if (!empty($out)) {
            $lines = array_filter(array_map('trim', explode("\n", $out)));
            if (!empty($lines)) {
                $path = reset($lines);
                if (@file_exists($path) && @is_executable($path)) {
                    $cachedPath = $path;
                    return $cachedPath;
                }
            }
        }

        // 2. Check common known paths
        $candidates = [
            'C:\\ffmpeg\\bin\\ffprobe.exe',
            'C:\\xampp\\ffmpeg\\bin\\ffprobe.exe',
            'C:\\Program Files\\ffmpeg\\bin\\ffprobe.exe',
            '/usr/bin/ffprobe',
            '/usr/local/bin/ffprobe'
        ];

        foreach ($candidates as $cand) {
            if (@file_exists($cand) && @is_executable($cand)) {
                $cachedPath = $cand;
                return $cachedPath;
            }
        }

        $cachedPath = '';
        return null;
    }

    /**
     * Extract duration using ffprobe if available
     */
    public static function extractFfprobeDuration(string $filePath): ?int {
        $ffprobe = self::findFfprobeBinary();
        if (!$ffprobe) {
            return null;
        }

        $cmd = escapeshellarg($ffprobe) . ' -v error -show_entries format=duration -of default=noprint_wrappers=1:nokey=1 ' . escapeshellarg($filePath);
        $output = @shell_exec($cmd);
        if ($output !== null && is_numeric(trim($output))) {
            $val = (float)trim($output);
            if ($val > 0) {
                return (int)round($val);
            }
        }
        return null;
    }

    /**
     * Pure PHP ISO BMFF / MP4 metadata parser
     * Reads movie header box (mvhd), track header box (mdhd),
     * movie extends box (mehd), and movie fragment random access (tfra).
     * Works without any external dependencies or extensions in < 1ms.
     */
    public static function extractNativeMp4Duration(string $filePath): ?int {
        if (!@file_exists($filePath) || !@is_readable($filePath)) {
            return null;
        }

        $fp = @fopen($filePath, 'rb');
        if (!$fp) {
            return null;
        }

        $fileSize = @filesize($filePath);
        if (!$fileSize) {
            @fclose($fp);
            return null;
        }

        $offset = 0;
        $mvhdDuration = null;
        $trackDurations = [];
        $mehdDuration = null;
        $tfraDuration = null;

        while ($offset < $fileSize) {
            fseek($fp, $offset, SEEK_SET);
            $header = fread($fp, 8);
            if (strlen($header) < 8) break;

            $atomSize = unpack('N', substr($header, 0, 4))[1];
            $atomType = substr($header, 4, 4);

            $headerSize = 8;
            if ($atomSize === 1) {
                $extSize = fread($fp, 8);
                if (strlen($extSize) < 8) break;
                $parts = unpack('N2', $extSize);
                $atomSize = ($parts[1] << 32) | $parts[2];
                $headerSize = 16;
            } elseif ($atomSize === 0) {
                $atomSize = $fileSize - $offset;
            }

            if ($atomType === 'moov') {
                $moovEnd = $offset + $atomSize;
                $mOff = $offset + $headerSize;

                while ($mOff < $moovEnd) {
                    fseek($fp, $mOff, SEEK_SET);
                    $subHeader = fread($fp, 8);
                    if (strlen($subHeader) < 8) break;

                    $subSize = unpack('N', substr($subHeader, 0, 4))[1];
                    $subType = substr($subHeader, 4, 4);
                    if ($subSize < 8) break;

                    if ($subType === 'mvhd') {
                        $mvhdData = fread($fp, min(32, $subSize - 8));
                        if (strlen($mvhdData) >= 20) {
                            $version = ord($mvhdData[0]);
                            if ($version === 0 && strlen($mvhdData) >= 20) {
                                $timescale = unpack('N', substr($mvhdData, 12, 4))[1];
                                $rawDur = unpack('N', substr($mvhdData, 16, 4))[1];
                                if ($timescale > 0 && $rawDur > 0) {
                                    $mvhdDuration = $rawDur / $timescale;
                                }
                            } elseif ($version === 1 && strlen($mvhdData) >= 28) {
                                $timescale = unpack('N', substr($mvhdData, 20, 4))[1];
                                $rawParts = unpack('N2', substr($mvhdData, 24, 8));
                                $rawDur = ($rawParts[1] << 32) | $rawParts[2];
                                if ($timescale > 0 && $rawDur > 0) {
                                    $mvhdDuration = $rawDur / $timescale;
                                }
                            }
                        }
                    } elseif ($subType === 'trak') {
                        $trakEnd = $mOff + $subSize;
                        $tOff = $mOff + 8;
                        while ($tOff < $trakEnd) {
                            fseek($fp, $tOff, SEEK_SET);
                            $tHeader = fread($fp, 8);
                            if (strlen($tHeader) < 8) break;
                            $tSize = unpack('N', substr($tHeader, 0, 4))[1];
                            $tType = substr($tHeader, 4, 4);
                            if ($tSize < 8) break;

                            if ($tType === 'mdia') {
                                $mdiaEnd = $tOff + $tSize;
                                $mdOff = $tOff + 8;
                                while ($mdOff < $mdiaEnd) {
                                    fseek($fp, $mdOff, SEEK_SET);
                                    $mdHeader = fread($fp, 8);
                                    if (strlen($mdHeader) < 8) break;
                                    $mdSize = unpack('N', substr($mdHeader, 0, 4))[1];
                                    $mdType = substr($mdHeader, 4, 4);
                                    if ($mdSize < 8) break;

                                    if ($mdType === 'mdhd') {
                                        $mdhdData = fread($fp, min(32, $mdSize - 8));
                                        if (strlen($mdhdData) >= 20) {
                                            $mVer = ord($mdhdData[0]);
                                            if ($mVer === 0 && strlen($mdhdData) >= 20) {
                                                $ts = unpack('N', substr($mdhdData, 12, 4))[1];
                                                $dur = unpack('N', substr($mdhdData, 16, 4))[1];
                                                if ($ts > 0 && $dur > 0) {
                                                    $trackDurations[] = $dur / $ts;
                                                }
                                            } elseif ($mVer === 1 && strlen($mdhdData) >= 28) {
                                                $ts = unpack('N', substr($mdhdData, 20, 4))[1];
                                                $p = unpack('N2', substr($mdhdData, 24, 8));
                                                $dur = ($p[1] << 32) | $p[2];
                                                if ($ts > 0 && $dur > 0) {
                                                    $trackDurations[] = $dur / $ts;
                                                }
                                            }
                                        }
                                    }
                                    $mdOff += $mdSize;
                                }
                            }
                            $tOff += $tSize;
                        }
                    } elseif ($subType === 'mvex') {
                        $mvexEnd = $mOff + $subSize;
                        $mxOff = $mOff + 8;
                        while ($mxOff < $mvexEnd) {
                            fseek($fp, $mxOff, SEEK_SET);
                            $mxHeader = fread($fp, 8);
                            if (strlen($mxHeader) < 8) break;
                            $mxSize = unpack('N', substr($mxHeader, 0, 4))[1];
                            $mxType = substr($mxHeader, 4, 4);
                            if ($mxSize < 8) break;

                            if ($mxType === 'mehd') {
                                $mehdData = fread($fp, min(16, $mxSize - 8));
                                $v = ord($mehdData[0]);
                                if ($v === 0 && strlen($mehdData) >= 8) {
                                    $d = unpack('N', substr($mehdData, 4, 4))[1];
                                    if ($d > 0) $mehdDuration = $d / 1000;
                                } elseif ($v === 1 && strlen($mehdData) >= 12) {
                                    $p = unpack('N2', substr($mehdData, 4, 8));
                                    $d = ($p[1] << 32) | $p[2];
                                    if ($d > 0) $mehdDuration = $d / 1000;
                                }
                            }
                            $mxOff += $mxSize;
                        }
                    }

                    $mOff += $subSize;
                }
            } elseif ($atomType === 'mfra') {
                $mfraEnd = $offset + $atomSize;
                $mfOff = $offset + $headerSize;
                while ($mfOff < $mfraEnd) {
                    fseek($fp, $mfOff, SEEK_SET);
                    $mfHeader = fread($fp, 8);
                    if (strlen($mfHeader) < 8) break;
                    $mfSize = unpack('N', substr($mfHeader, 0, 4))[1];
                    $mfType = substr($mfHeader, 4, 4);
                    if ($mfSize < 8) break;

                    if ($mfType === 'tfra') {
                        $tfraData = fread($fp, min(24, $mfSize - 8));
                        if (strlen($tfraData) >= 16) {
                            $ver = ord($tfraData[0]);
                            $lenField = unpack('N', substr($tfraData, 8, 4))[1];
                            $numEntries = unpack('N', substr($tfraData, 12, 4))[1];
                            if ($numEntries > 0) {
                                $trafLen = (($lenField >> 4) & 0x03) + 1;
                                $trunLen = (($lenField >> 2) & 0x03) + 1;
                                $sampleLen = ($lenField & 0x03) + 1;
                                $timeLen = ($ver === 1) ? 8 : 4;
                                $moofOffLen = ($ver === 1) ? 8 : 4;
                                $entrySize = $timeLen + $moofOffLen + $trafLen + $trunLen + $sampleLen;

                                $lastEntryOffset = 16 + ($numEntries - 1) * $entrySize;
                                fseek($fp, $mfOff + 8 + $lastEntryOffset, SEEK_SET);
                                if ($ver === 0) {
                                    $entryTimeData = fread($fp, 4);
                                    if (strlen($entryTimeData) === 4) {
                                        $lastTime = unpack('N', $entryTimeData)[1];
                                    }
                                } else {
                                    $entryTimeData = fread($fp, 8);
                                    if (strlen($entryTimeData) === 8) {
                                        $p = unpack('N2', $entryTimeData);
                                        $lastTime = ($p[1] << 32) | $p[2];
                                    }
                                }
                                if (isset($lastTime) && $lastTime > 0) {
                                    $tfraDuration = $lastTime / 30000;
                                }
                            }
                        }
                    }
                    $mfOff += $mfSize;
                }
            }

            if ($atomSize <= 0) break;
            $offset += $atomSize;
        }
        @fclose($fp);

        if ($mvhdDuration !== null && $mvhdDuration > 0) {
            return (int)round($mvhdDuration);
        }
        if (!empty($trackDurations)) {
            return (int)round(max($trackDurations));
        }
        if ($mehdDuration !== null && $mehdDuration > 0) {
            return (int)round($mehdDuration);
        }
        if ($tfraDuration !== null && $tfraDuration > 0) {
            return (int)round($tfraDuration);
        }
        return null;
    }

    /**
     * Get actual video duration in seconds.
     * Uses ffprobe if configured; falls back to native binary parser.
     */
    public static function getVideoActualDuration(string $filePath): ?int {
        if (!@file_exists($filePath) || !@is_readable($filePath)) {
            return null;
        }

        // 1. Try ffprobe first if available
        $ffDur = self::extractFfprobeDuration($filePath);
        if ($ffDur !== null && $ffDur > 0) {
            return $ffDur;
        }

        // 2. Try native MP4 binary parser
        $nativeDur = self::extractNativeMp4Duration($filePath);
        if ($nativeDur !== null && $nativeDur > 0) {
            return $nativeDur;
        }

        return null;
    }

    /**
     * Format duration into clean human-readable representation:
     * - Under 60 seconds: "45 sec"
     * - 60s or longer: "15 min", "18 min 41 sec", "1 min 20 sec"
     * - 60min or longer: "1 hr 5 min 20 sec", "1 hr"
     * - Missing / 0 / invalid: "Duration unavailable"
     */
    public static function formatVideoDuration($seconds): string {
        if ($seconds === null || $seconds === false || $seconds === '' || !is_numeric($seconds) || (int)$seconds <= 0) {
            return 'Duration unavailable';
        }

        $totalSeconds = (int)round((float)$seconds);
        $hours = (int)floor($totalSeconds / 3600);
        $minutes = (int)floor(($totalSeconds % 3600) / 60);
        $secs = $totalSeconds % 60;

        if ($hours > 0) {
            if ($minutes > 0 && $secs > 0) {
                return "{$hours} hr {$minutes} min {$secs} sec";
            } elseif ($minutes > 0 && $secs === 0) {
                return "{$hours} hr {$minutes} min";
            } elseif ($minutes === 0 && $secs > 0) {
                return "{$hours} hr {$secs} sec";
            } else {
                return "{$hours} hr";
            }
        }

        if ($minutes > 0) {
            if ($secs > 0) {
                return "{$minutes} min {$secs} sec";
            } else {
                return "{$minutes} min";
            }
        }

        return "{$secs} sec";
    }

    /**
     * Resolve actual duration for a video row.
     * If local file exists, verifies/extracts metadata and syncs MySQL if different.
     */
    public static function resolveAndSyncVideoDuration(PDO $conn, array &$video): void {
        $filePath = $video['file_path'] ?? '';
        $videoType = $video['video_type'] ?? 'local';

        // Check if local file
        $isLocal = ($videoType === 'local') || (!empty($filePath) && !preg_match('/^https?:\/\//i', $filePath));

        if ($isLocal && !empty($filePath)) {
            // Check in uploads/videos/ directory
            $uploadDir = __DIR__ . '/../uploads/videos/';
            $fullPath = $uploadDir . $filePath;

            if (@file_exists($fullPath)) {
                $actualDuration = self::getVideoActualDuration($fullPath);
                if ($actualDuration !== null && $actualDuration > 0) {
                    if ((int)($video['duration'] ?? 0) !== $actualDuration) {
                        // Update database with true duration
                        try {
                            $stmt = $conn->prepare("UPDATE videos SET duration = ? WHERE id = ?");
                            $stmt->execute([$actualDuration, $video['id']]);
                        } catch (Exception $e) {
                            // Safe failover without crashing
                        }
                        $video['duration'] = $actualDuration;
                    }
                    return;
                }
            }
        }

        // For external/unreachable videos, keep stored DB duration if valid
        if (empty($video['duration']) || (int)$video['duration'] <= 0) {
            $video['duration'] = null;
        }
    }
}

// Global procedural helper functions for clean template usage
if (!function_exists('formatVideoDuration')) {
    function formatVideoDuration($seconds): string {
        return VideoMetadataHelper::formatVideoDuration($seconds);
    }
}

if (!function_exists('getVideoActualDuration')) {
    function getVideoActualDuration(string $filePath): ?int {
        return VideoMetadataHelper::getVideoActualDuration($filePath);
    }
}

if (!function_exists('resolveAndSyncVideoDuration')) {
    function resolveAndSyncVideoDuration(PDO $conn, array &$video): void {
        VideoMetadataHelper::resolveAndSyncVideoDuration($conn, $video);
    }
}
