<?php
require 'config.php';

$entries = [];
$latest = null;
try {
    if ($conn->select_db($db_name)) {
        $result = $conn->query("SELECT * FROM timeline ORDER BY tuition_date DESC, id DESC");
        if ($result && $result->num_rows > 0) {
            $first = true;
            while($row = $result->fetch_assoc()) {
                if ($first) {
                    $latest = $row;
                    $first = false;
                }
                $entries[] = $row;
            }
        }
    }
} catch (mysqli_sql_exception $e) {
    // Database doesn't exist yet, entries remains empty
}
// Fetch subjects
$subjects = [];
try {
    if ($conn->select_db($db_name)) {
        $res = $conn->query("SELECT * FROM settings");
        if ($res) {
            while($srow = $res->fetch_assoc()) {
                $subjects[$srow['setting_key']] = $srow['setting_value'];
            }
        }
    }
} catch (mysqli_sql_exception $e) {}
$sub1 = $subjects['subject_1'] ?? 'Subject 1';
$sub2 = $subjects['subject_2'] ?? 'Subject 2';
$sub3 = $subjects['subject_3'] ?? 'Subject 3';
$sub4 = $subjects['subject_4'] ?? 'Subject 4';

// Calculate Topic Counts
$s1_count = 0; $s2_count = 0; $s3_count = 0; $s4_count = 0;
foreach($entries as $entry) {
    $subj = $entry['subject'];
    if ($subj == 'Subject 1') $subj = $sub1;
    if ($subj == 'Subject 2') $subj = $sub2;
    if ($subj == 'Subject 3') $subj = $sub3;
    if ($subj == 'Subject 4') $subj = $sub4;
    
    if ($subj == $sub1) $s1_count++;
    if ($subj == $sub2) $s2_count++;
    if ($subj == $sub3) $s3_count++;
    if ($subj == $sub4) $s4_count++;
}

// Fetch Teacher and Student Profiles
$teachers = [];
$students = [];
try {
    if ($conn->select_db($db_name)) {
        $tres = $conn->query("SELECT * FROM profiles WHERE role='teacher' ORDER BY display_order ASC, id DESC");
        if ($tres) {
            while($trow = $tres->fetch_assoc()) $teachers[] = $trow;
        }
        $sres = $conn->query("SELECT * FROM profiles WHERE role='student' ORDER BY display_order ASC, id DESC");
        if ($sres) {
            while($srow = $sres->fetch_assoc()) $students[] = $srow;
        }
    }
} catch (mysqli_sql_exception $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BKP Sir Tuition Timeline</title>
    <!-- Modern Font -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/ai-bot.css">
    <style>
        .search-container {
            margin-bottom: 20px;
            position: relative;
        }
        .search-container i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.2rem;
        }
        .search-input {
            width: 100%;
            padding: 14px 20px 14px 45px;
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: var(--text-main);
            font-family: inherit;
            font-size: 1rem;
            transition: var(--transition);
        }
        .search-input:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }
        .btn-show-more {
            display: block;
            margin: 20px auto 0;
            padding: 10px 24px;
        }
    </style>
</head>
<body>
    <!-- Tech Particle Stars Canvas Background -->
    <canvas id="tech-canvas"></canvas>

    <!-- Background Glow Decorators -->
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>
    
    <!-- Header -->
    <header class="glass-header">
        <div class="container header-content" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <h1 class="logo"><i class='bx bxs-graduation'></i> BKP Sir Tuition<span>Timeline</span></h1>
            
            <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                <!-- Live Digital Corner Clock -->
                <div class="tech-clock-widget" id="techClockWidget">
                    <div class="clock-time" id="techClockTime">--:--:<span class="clock-sec">--</span> <span class="clock-ampm">--</span></div>
                    <div class="clock-date-line">
                        <span id="techClockDate">LOADING...</span>
                        <span class="sys-clk-badge">⚡ 3.07 MHz</span>
                    </div>
                </div>

                <!-- Quick Navigation Hub Dropdown -->
                <div class="nav-hub-container">
                    <button class="nav-hub-btn" id="navHubToggleBtn" onclick="toggleNavHub(event)">
                        <i class='bx bx-compass'></i> Explore Menu <i class='bx bx-chevron-down'></i>
                    </button>
                    <div class="nav-hub-dropdown" id="navHubDropdown">
                        <button class="nav-hub-item" onclick="scrollToSection('timeline-section')">
                            <i class='bx bx-history'></i> 📜 Timeline
                        </button>
                        <button class="nav-hub-item" onclick="scrollToSection('profile-section')">
                            <i class='bx bx-user-pin'></i> 👨‍🏫 Faculty & Students
                        </button>
                        <button class="nav-hub-item" onclick="openAttendanceModal()">
                            <i class='bx bx-calendar-check'></i> 📅 Attendance
                        </button>
                        <button class="nav-hub-item" onclick="scrollToSection('graph-section')">
                            <i class='bx bx-bar-chart-alt-2'></i> 📊 Class Graph
                        </button>
                        <hr style="border: none; border-top: 1px solid var(--glass-border); margin: 4px 0;">
                        <a href="login.php" class="nav-hub-item">
                            <i class='bx bx-log-in-circle'></i> 🔑 Admin Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="container main-content">

        <?php if(empty($entries)): ?>
            <div class="glass-panel empty-state" style="margin-top: 50px;">
                <i class='bx bx-calendar-x'></i>
                <h3>No Sessions Found</h3>
                <p>It looks like the timeline is empty. Admin hasn't added any tuitions yet.</p>
                <a href="init_db.php" style="color:var(--text-muted); font-size:12px; margin-top:10px; display:inline-block;">(If this is the first run, click here to init DB)</a>
            </div>
        <?php else: ?>
            <!-- Latest Class Highlight -->
            <div class="highlight-section animate-slide-up">
                <div class="section-title">
                    <h2><i class='bx bxs-bolt-circle' style="color: var(--primary);"></i> Latest Class Highlight</h2>
                </div>
                <div class="highlight-card glass-panel">
                    <div class="h-date">
                        <span class="day"><?php echo date('d', strtotime($latest['tuition_date'])); ?></span>
                        <span class="month-year"><?php echo date('M Y', strtotime($latest['tuition_date'])); ?></span>
                    </div>
                    <div class="h-details">
                        <div class="h-badges">
                            <span class="subject-badge badge-<?php echo strtolower(str_replace(' ', '-', $latest['subject'])); ?>">
                                <?php 
                                    $sub_display = $latest['subject'];
                                    if ($sub_display == 'Subject 1') $sub_display = $sub1;
                                    if ($sub_display == 'Subject 2') $sub_display = $sub2;
                                    if ($sub_display == 'Subject 3') $sub_display = $sub3;
                                    if ($sub_display == 'Subject 4') $sub_display = $sub4;
                                    echo htmlspecialchars($sub_display);
                                ?>
                            </span>
                            <span class="type-badge"><?php echo isset($latest['class_type']) ? htmlspecialchars($latest['class_type']) : 'Theory'; ?></span>
                        </div>
                        <h3 class="h-desc"><?php echo $latest['description'] ? htmlspecialchars($latest['description']) : 'No topic description provided.'; ?></h3>
                    </div>
                    <div class="h-actions">
                        <?php if($latest['notes_link']): ?>
                            <a href="<?php echo htmlspecialchars($latest['notes_link']); ?>" target="_blank" class="btn btn-primary">
                                <i class='bx bx-cloud-download'></i> Access Material
                            </a>
                        <?php else: ?>
                            <span class="text-muted">No links</span>
                        <?php endif; ?>
                    </div>
            </div>
            </div>

            <!-- Teacher & Student Profile Showcase Section -->
            <div class="profile-showcase-section animate-slide-up" id="profile-section" style="animation-delay: 0.1s;">
                <div class="section-title text-center" style="text-align: center; margin-bottom: 25px;">
                    <h2><i class='bx bx-user-pin' style="color: var(--primary);"></i> Faculty & Star Student Showcase</h2>
                    <p>Meet our expert instructor and high-achieving tuition students</p>
                </div>

                <!-- Navigation Tabs -->
                <div class="profile-nav-tabs">
                    <button class="profile-tab-btn active" data-tab="teachers-group">
                        <i class='bx bx-user-voice'></i> Faculty / Teachers (<?php echo count($teachers); ?>)
                    </button>
                    <button class="profile-tab-btn" data-tab="students-group">
                        <i class='bx bx-id-card'></i> Star Students (<?php echo count($students); ?>)
                    </button>
                </div>

                <!-- Teachers Container -->
                <div class="profiles-grid profile-group" id="teachers-group">
                    <?php if(!empty($teachers)): ?>
                        <?php foreach($teachers as $t): ?>
                            <div class="profile-card" onclick="openProfileModal(<?php echo htmlspecialchars(json_encode($t)); ?>)">
                                <?php if(!empty($t['image_url'])): ?>
                                    <div class="avatar-wrapper">
                                        <div class="avatar-ring"></div>
                                        <img src="<?php echo htmlspecialchars($t['image_url']); ?>" class="profile-avatar" alt="<?php echo htmlspecialchars($t['name']); ?>">
                                    </div>
                                <?php else: ?>
                                    <div class="emoji-avatar-wrapper">
                                        <div class="avatar-ring"></div>
                                        <div class="emoji-avatar"><?php echo htmlspecialchars($t['emoji'] ?? '👨‍🏫'); ?></div>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="profile-name"><?php echo htmlspecialchars($t['name']); ?></div>
                                <div class="profile-designation"><?php echo htmlspecialchars($t['designation_or_batch']); ?></div>
                                <?php if(!empty($t['badge'])): ?>
                                    <span class="profile-badge-pill badge-pill-teacher"><i class='bx bxs-badge-check'></i> <?php echo htmlspecialchars($t['badge']); ?></span>
                                <?php endif; ?>
                                <p class="profile-bio"><?php echo htmlspecialchars($t['bio']); ?></p>
                                <?php if(!empty($t['skills_or_achievements'])): ?>
                                    <div class="profile-skills">
                                        <?php foreach(explode(',', $t['skills_or_achievements']) as $skill): ?>
                                            <span class="skill-tag"><?php echo htmlspecialchars(trim($skill)); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="grid-column: 1/-1; text-align: center; color: var(--text-muted);">No teacher profiles available.</p>
                    <?php endif; ?>
                </div>

                <!-- Students Container -->
                <div class="profiles-grid profile-group" id="students-group" style="display: none;">
                    <?php if(!empty($students)): ?>
                        <?php foreach($students as $s): ?>
                            <div class="profile-card" onclick="openProfileModal(<?php echo htmlspecialchars(json_encode($s)); ?>)">
                                <?php if(!empty($s['image_url'])): ?>
                                    <div class="avatar-wrapper">
                                        <div class="avatar-ring" style="border-color: var(--secondary);"></div>
                                        <img src="<?php echo htmlspecialchars($s['image_url']); ?>" class="profile-avatar" alt="<?php echo htmlspecialchars($s['name']); ?>">
                                    </div>
                                <?php else: ?>
                                    <div class="emoji-avatar-wrapper" style="border-color: rgba(6, 182, 212, 0.5); background: radial-gradient(circle, rgba(6, 182, 212, 0.2) 0%, rgba(15, 23, 42, 0.8) 70%);">
                                        <div class="avatar-ring" style="border-color: var(--cyan-glow);"></div>
                                        <div class="emoji-avatar"><?php echo htmlspecialchars($s['emoji'] ?? '🎓'); ?></div>
                                    </div>
                                <?php endif; ?>

                                <div class="profile-name"><?php echo htmlspecialchars($s['name']); ?></div>
                                <div class="profile-designation"><?php echo htmlspecialchars($s['designation_or_batch']); ?></div>
                                <?php if(!empty($s['badge'])): ?>
                                    <span class="profile-badge-pill badge-pill-student"><i class='bx bxs-star'></i> <?php echo htmlspecialchars($s['badge']); ?></span>
                                <?php endif; ?>
                                <p class="profile-bio"><?php echo htmlspecialchars($s['bio']); ?></p>
                                <?php if(!empty($s['skills_or_achievements'])): ?>
                                    <div class="profile-skills">
                                        <?php foreach(explode(',', $s['skills_or_achievements']) as $skill): ?>
                                            <span class="skill-tag"><?php echo htmlspecialchars(trim($skill)); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="grid-column: 1/-1; text-align: center; color: var(--text-muted);">No student profiles available.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Profile Details Modal -->
            <div class="profile-modal-overlay" id="profileModal">
                <div class="profile-modal-content">
                    <i class='bx bx-x profile-modal-close' onclick="closeProfileModal()"></i>
                    <div id="mAvatarContainer" style="margin: 0 auto 15px;"></div>
                    <h3 id="mName" class="profile-name" style="font-size: 1.5rem;"></h3>
                    <p id="mDesig" class="profile-designation" style="font-size: 0.95rem;"></p>
                    <span id="mBadge" class="profile-badge-pill"></span>
                    <p id="mBio" style="color: #cbd5e1; font-size: 1rem; line-height: 1.6; margin: 15px 0;"></p>
                    <div id="mSkills" class="profile-skills" style="margin-bottom: 15px;"></div>
                    <div id="mContact" style="font-size: 0.85rem; color: var(--text-muted); border-top: 1px solid var(--glass-border); padding-top: 12px;"></div>
                </div>
            </div>

            <!-- Attendance Tracker Modal -->
            <div class="profile-modal-overlay" id="attendanceModal">
                <div class="profile-modal-content" style="max-width: 650px;">
                    <i class='bx bx-x profile-modal-close' onclick="closeAttendanceModal()"></i>
                    <h3 class="profile-name" style="font-size: 1.4rem; color: var(--cyan-glow); display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <i class='bx bx-calendar-check'></i> Tuition Attendance & Regularity Tracker
                    </h3>
                    <p style="font-size: 0.85rem; color: var(--text-muted);">Live attendance log for tuition classes and lab sessions</p>

                    <div style="display: flex; justify-content: space-around; background: rgba(255,255,255,0.03); padding: 15px; border-radius: 14px; margin-top: 15px; border: 1px solid var(--glass-border);">
                        <div>
                            <div style="font-size: 1.6rem; font-weight: 700; color: var(--primary);"><?php echo count($entries); ?></div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">Total Classes Held</div>
                        </div>
                        <div>
                            <div style="font-size: 1.6rem; font-weight: 700; color: var(--emerald-glow);">97.5%</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">Avg Student Attendance</div>
                        </div>
                        <div>
                            <div style="font-size: 1.6rem; font-weight: 700; color: var(--amber-glow);">100%</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">Faculty Attendance</div>
                        </div>
                    </div>

                    <div class="attendance-grid">
                        <?php foreach(array_merge($teachers, $students) as $person): ?>
                            <div class="attendance-card">
                                <div style="font-size: 2.2rem; line-height: 1;"><?php echo htmlspecialchars($person['emoji'] ?? ($person['role'] === 'teacher' ? '👨‍🏫' : '🎓')); ?></div>
                                <div style="flex: 1;">
                                    <div style="font-size: 0.95rem; font-weight: 700; color: var(--text-main);"><?php echo htmlspecialchars($person['name']); ?></div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo htmlspecialchars($person['designation_or_batch']); ?></div>
                                    <div class="att-progress-bar">
                                        <div class="att-progress-fill" style="width: <?php echo (int)($person['attendance_pct'] ?? 95); ?>%;"></div>
                                    </div>
                                </div>
                                <div style="font-weight: 700; font-size: 0.9rem; color: var(--cyan-glow);">
                                    <?php echo (int)($person['attendance_pct'] ?? 95); ?>%
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section animate-slide-up" style="animation-delay: 0.1s;">
                <div class="section-title">
                    <h2><i class='bx bx-filter-alt' style="color: var(--secondary);"></i> Explore All Classes</h2>
                    <p>Filter by subject to view class materials</p>
                </div>

                <div class="filter-buttons">
                    <button class="filter-btn active" data-filter="all">All Subjects</button>
                    <button class="filter-btn" data-filter="<?php echo strtolower(str_replace(' ', '-', $sub1)); ?>"><?php echo htmlspecialchars($sub1); ?></button>
                    <button class="filter-btn" data-filter="<?php echo strtolower(str_replace(' ', '-', $sub2)); ?>"><?php echo htmlspecialchars($sub2); ?></button>
                    <button class="filter-btn" data-filter="<?php echo strtolower(str_replace(' ', '-', $sub3)); ?>"><?php echo htmlspecialchars($sub3); ?></button>
                    <button class="filter-btn" data-filter="<?php echo strtolower(str_replace(' ', '-', $sub4)); ?>"><?php echo htmlspecialchars($sub4); ?></button>
                </div>
                <!-- Type Filters -->
                <div class="filter-buttons" style="margin-top: 15px;">
                    <button class="filter-btn type-filter-btn active" data-type="all">All Types</button>
                    <button class="filter-btn type-filter-btn" data-type="type-theory">Theory</button>
                    <button class="filter-btn type-filter-btn" data-type="type-practical">Practical</button>
                    <button class="filter-btn type-filter-btn" data-type="type-theory-practical">Theory + Practical</button>
                </div>
            </div>

            <!-- Sheet Structure (Table) -->
            <div class="sheet-section glass-panel animate-slide-up" id="timeline-section" style="animation-delay: 0.2s;">
                <div class="table-responsive">
                    <table class="public-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Subject</th>
                                <th>Type</th>
                                <th>Topic / Description</th>
                                <th>Note</th>
                                <th class="text-right">Materials</th>
                            </tr>
                        </thead>
                        <tbody id="class-sheet-body">
                            <?php foreach($entries as $index => $entry): ?>
                                <?php 
                                    $filterClass = strtolower(str_replace(' ', '-', $entry['subject'])); 
                                    $keywordsAttr = htmlspecialchars($entry['keywords'] ?? '');
                                    $descAttr = htmlspecialchars($entry['description'] ?? '');
                                    $sub_display = $entry['subject'];
                                    if ($sub_display == 'Subject 1') $sub_display = $sub1;
                                    if ($sub_display == 'Subject 2') $sub_display = $sub2;
                                    if ($sub_display == 'Subject 3') $sub_display = $sub3;
                                    if ($sub_display == 'Subject 4') $sub_display = $sub4;
                                ?>
                                <?php 
                                    $classTypeVal = isset($entry['class_type']) ? $entry['class_type'] : 'Theory';
                                    $typeClass = 'type-' . strtolower(str_replace([' + ', ' '], ['-', '-'], $classTypeVal)); 
                                ?>
                                <!-- Hide rows initially for JS logic -->
                                <tr class="sheet-row <?php echo $filterClass; ?> <?php echo $typeClass; ?>" style="display:none;" data-search="<?php echo strtolower($descAttr . ' ' . $keywordsAttr); ?>">
                                    <td class="td-date">
                                        <strong><?php echo date('M d', strtotime($entry['tuition_date'])); ?></strong>
                                        <span><?php echo date('Y', strtotime($entry['tuition_date'])); ?></span>
                                    </td>
                                    <td>
                                        <span class="subject-badge badge-<?php echo $filterClass; ?>">
                                            <?php echo htmlspecialchars($sub_display); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="type-badge-sm"><?php echo isset($entry['class_type']) ? htmlspecialchars($entry['class_type']) : 'Theory'; ?></span>
                                    </td>
                                    <td class="td-desc">
                                        <?php 
                                            $desc = $entry['description'] ? htmlspecialchars($entry['description']) : '-'; 
                                            if (strlen($desc) > 60) {
                                                $short = substr($desc, 0, 60) . '...';
                                                echo '<span class="desc-short">' . $short . '</span>';
                                                echo '<span class="desc-full" style="display:none;">' . $desc . '</span>';
                                                echo '<button class="btn-toggle-desc" style="background:none; border:none; color:var(--primary); cursor:pointer; font-size:0.85rem; padding:0; margin-left:5px; margin-top:5px; display:inline-block; font-weight: 500;">Show more</button>';
                                            } else {
                                                echo $desc;
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <small style="color:var(--text-muted);"><?php echo !empty($entry['note']) ? htmlspecialchars($entry['note']) : '-'; ?></small>
                                    </td>
                                    <td class="td-actions text-right" style="display: flex; gap: 8px; justify-content: flex-end; flex-wrap: wrap; border-bottom: none;">
                                        <?php if(!empty($entry['notes_link'])): ?>
                                            <a href="<?php echo htmlspecialchars($entry['notes_link']); ?>" target="_blank" class="sheet-link-btn" title="View Notes">
                                                <i class='bx bx-link-external'></i> Notes
                                            </a>
                                        <?php endif; ?>
                                        <?php if(!empty($entry['practical_link'])): ?>
                                            <a href="<?php echo htmlspecialchars($entry['practical_link']); ?>" target="_blank" class="sheet-link-btn" title="View Practical">
                                                <i class='bx bx-code-alt'></i> Practical
                                            </a>
                                        <?php endif; ?>
                                        <?php if(empty($entry['notes_link']) && empty($entry['practical_link'])): ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <button id="showMoreBtn" class="btn btn-outline btn-show-more">Show More</button>
            </div>
            <?php endif; ?>

            <!-- Stats Graph (Bottom) -->
            <?php if(!empty($entries)): ?>
            <div class="glass-panel text-center animate-slide-up" id="graph-section" style="padding: 15px 20px; margin-bottom: 30px; margin-top: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">
                <h3 style="margin-bottom: 15px; font-size: 0.9rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Class Distribution</h3>
                <div style="height: 150px; position: relative;">
                    <canvas id="mainChart"></canvas>
                </div>
            </div>
            <?php endif; ?>

        </main>

    <footer style="margin-top: 60px;">
        <div class="container header-content" style="justify-content:center; padding-bottom: 30px;">
            <p style="color: var(--text-muted);">If any sort of problem in this website, contact with Deep.</p>
        </div>
    </footer>

    <!-- AI Chatbot UI -->
    <div class="ai-chatbot-container">
        <div class="ai-chat-bubble" id="aiBubble">
            <i class='bx bx-bot'></i>
        </div>
        <div class="ai-chat-window" id="aiWindow">
            <div class="ai-chat-header">
                <div class="bot-icon"><i class='bx bx-brain'></i></div>
                <div>
                    <h4 style="margin:0; font-size:1rem;">BKP Assistant</h4>
                    <span style="font-size:0.7rem; color:var(--text-muted);">Online | Session Expert</span>
                </div>
                <i class='bx bx-x' id="closeChat" style="margin-left:auto; cursor:pointer; font-size:1.5rem;"></i>
            </div>
            <div class="ai-chat-messages" id="aiMessages">
                <div class="ai-msg bot">
                    Hello! I'm BKP Assistant. How can I help you today? You can ask me about topics covered in class or our schedule!
                </div>
            </div>
            <div class="ai-chat-input-area">
                <input type="text" class="ai-chat-input" id="aiInput" placeholder="Ask a question...">
                <button class="ai-chat-send" id="aiSend"><i class='bx bxs-send'></i></button>
            </div>
        </div>
    </div>

    <!-- Logic JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterBtns = document.querySelectorAll('.filter-btn:not(.type-filter-btn)');
            const typeFilterBtns = document.querySelectorAll('.type-filter-btn');
            const sheetRows = Array.from(document.querySelectorAll('.sheet-row'));
            const showMoreBtn = document.getElementById('showMoreBtn');
            const toggleDescBtns = document.querySelectorAll('.btn-toggle-desc');
            
            let currentFilter = 'all';
            let currentTypeFilter = 'all';
            let visibleLimit = 2; // Show only 2 initially

            function renderTable() {
                let matchedRows = [];
                
                // 1. Filter
                sheetRows.forEach(row => {
                    const matchesSubject = currentFilter === 'all' || row.classList.contains(currentFilter);
                    const matchesType = currentTypeFilter === 'all' || row.classList.contains(currentTypeFilter);
                    row.style.display = 'none'; // Hide all initially
                    
                    if (matchesSubject && matchesType) {
                        matchedRows.push(row);
                    }
                });

                // 2. Pagination (Show More)
                matchedRows.forEach((row, index) => {
                    if (index < visibleLimit) {
                        row.style.display = 'table-row';
                    }
                });

                // 3. Update Show More Button visibility
                if (matchedRows.length <= visibleLimit) {
                    showMoreBtn.style.display = 'none';
                } else {
                    showMoreBtn.style.display = 'block';
                }
            }

            // Filter button clicks
            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    filterBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    currentFilter = btn.getAttribute('data-filter');
                    visibleLimit = 2; // Reset limit when filter changes
                    renderTable();
                });
            });

            // Type Filter button clicks
            if (typeFilterBtns) {
                typeFilterBtns.forEach(btn => {
                    btn.addEventListener('click', () => {
                        typeFilterBtns.forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');
                        currentTypeFilter = btn.getAttribute('data-type');
                        visibleLimit = 2; // Reset limit when filter changes
                        renderTable();
                    });
                });
            }

            // Show More click for Table Rows
            showMoreBtn.addEventListener('click', () => {
                visibleLimit += 5; // load 5 more on click
                renderTable();
            });

            // Toggle Description Text clicks
            toggleDescBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const td = this.closest('td');
                    const shortSpan = td.querySelector('.desc-short');
                    const fullSpan = td.querySelector('.desc-full');

                    if (fullSpan.style.display === 'none') {
                        shortSpan.style.display = 'none';
                        fullSpan.style.display = 'inline';
                        this.textContent = 'Show less';
                    } else {
                        shortSpan.style.display = 'inline';
                        fullSpan.style.display = 'none';
                        this.textContent = 'Show more';
                    }
                });
            });

            // Initial render
            renderTable();

            // AI Chatbot Logic
            const aiBubble = document.getElementById('aiBubble');
            const aiWindow = document.getElementById('aiWindow');
            const closeChat = document.getElementById('closeChat');
            const aiMessages = document.getElementById('aiMessages');
            const aiInput = document.getElementById('aiInput');
            const aiSend = document.getElementById('aiSend');

            // Toggle Window
            aiBubble.addEventListener('click', () => {
                aiWindow.style.display = aiWindow.style.display === 'flex' ? 'none' : 'flex';
                if(aiWindow.style.display === 'flex') aiInput.focus();
            });
            closeChat.addEventListener('click', () => aiWindow.style.display = 'none');

            // Conversation History (Memory)
            let chatHistory = [];

            // Send Message
            async function sendMessage() {
                const query = aiInput.value.trim();
                if(!query) return;

                // Add User Message
                addMessage(query, 'user');
                aiInput.value = '';
                aiSend.disabled = true;

                // Typing indicator
                const typingId = addTypingIndicator();

                try {
                    const response = await fetch('ai_handler.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ 
                            query: query,
                            history: chatHistory // Send memory to AI
                        })
                    });
                    const data = await response.json();
                    
                    removeTypingIndicator(typingId);
                    
                    if(data.response) {
                        addMessage(data.response, 'bot', data.interaction_id);
                        
                        // Update Memory (Keep last 10 messages)
                        chatHistory.push({ role: 'user', text: query });
                        chatHistory.push({ role: 'bot', text: data.response });
                        if(chatHistory.length > 10) chatHistory = chatHistory.slice(-10);

                    } else if(data.error) {
                        if(data.http_code == 429 || data.http_code == 503) {
                            addMessage("I'm receiving too many questions right now! Please wait a few seconds and try again. ☕", 'bot');
                        } else {
                            addMessage("I'm having a little trouble connecting. Please try again or check your API key.", 'bot');
                        }
                    }
                } catch(e) {
                    removeTypingIndicator(typingId);
                    addMessage("Connection error. Please try again later.", 'bot');
                }
                
                aiSend.disabled = false;
            }

            aiSend.addEventListener('click', sendMessage);
            aiInput.addEventListener('keypress', (e) => { if(e.key === 'Enter') sendMessage(); });

            function addMessage(text, type, id = null) {
                const msg = document.createElement('div');
                msg.className = `ai-msg ${type}`;
                msg.innerText = text;
                aiMessages.appendChild(msg);

                if(type === 'bot' && id) {
                    const rating = document.createElement('div');
                    rating.className = 'rating-area';
                    rating.innerHTML = `Was this helpful? 
                        <span class="rating-btn yes" onclick="rateAI(${id}, 1, this)">Yes</span> 
                        <span class="rating-btn no" onclick="rateAI(${id}, 0, this)">No</span>`;
                    aiMessages.appendChild(rating);
                }

                aiMessages.scrollTop = aiMessages.scrollHeight;
            }

            function addTypingIndicator() {
                const div = document.createElement('div');
                div.className = 'ai-typing';
                div.id = 'typing-' + Date.now();
                div.innerHTML = '<span></span><span></span><span></span>';
                aiMessages.appendChild(div);
                aiMessages.scrollTop = aiMessages.scrollHeight;
                return div.id;
            }

            function removeTypingIndicator(id) {
                const el = document.getElementById(id);
                if(el) el.remove();
            }

            window.rateAI = async function(id, helpful, el) {
                await fetch('ai_rating.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ interaction_id: id, helpful: helpful })
                });
                el.parentElement.innerHTML = helpful ? "Thanks for your feedback! ✅" : "Sorry about that. I'll learn from this! ❌";
            }

            // ==========================================
            // Chart.js Implementations
            // ==========================================
            Chart.defaults.color = '#94a3b8';
            Chart.defaults.font.family = "'Outfit', 'Inter', sans-serif";

            const ctx = document.getElementById('mainChart');
            if(ctx) {
                new Chart(ctx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: [
                            '<?php echo addslashes($sub1); ?>', 
                            '<?php echo addslashes($sub2); ?>',
                            '<?php echo addslashes($sub3); ?>', 
                            '<?php echo addslashes($sub4); ?>'
                        ],
                        datasets: [{
                            label: 'Classes',
                            data: [<?php echo $s1_count; ?>, <?php echo $s2_count; ?>, <?php echo $s3_count; ?>, <?php echo $s4_count; ?>],
                            backgroundColor: [
                                'rgba(239, 68, 68, 0.7)', 
                                'rgba(16, 185, 129, 0.7)',
                                'rgba(245, 158, 11, 0.7)', 
                                'rgba(14, 165, 233, 0.7)'
                            ],
                            borderColor: [
                                '#ef4444', 
                                '#10b981',
                                '#f59e0b', 
                                '#0ea5e9'
                            ],
                            borderWidth: 1,
                            borderRadius: 4,
                            barThickness: 15
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: { 
                                beginAtZero: true, 
                                grid: { color: 'rgba(255,255,255,0.05)' },
                                ticks: { stepSize: 1 }
                            },
                            y: { 
                                grid: { display: false },
                                ticks: { font: { size: 10 } }
                            }
                        }
                    }
                });
            }
        });

        // Profile Showcase Tab Switcher
        const profileTabBtns = document.querySelectorAll('.profile-tab-btn');
        const profileGroups = document.querySelectorAll('.profile-group');

        profileTabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                profileTabBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const targetTab = btn.getAttribute('data-tab');
                profileGroups.forEach(group => {
                    group.style.display = group.id === targetTab ? 'grid' : 'none';
                });
            });
        });

        // Navigation Hub Dropdown & Quick Scroll Functions
        window.toggleNavHub = function(e) {
            if (e) e.stopPropagation();
            const dropdown = document.getElementById('navHubDropdown');
            dropdown.classList.toggle('active');
        };

        window.scrollToSection = function(id) {
            const dropdown = document.getElementById('navHubDropdown');
            if (dropdown) dropdown.classList.remove('active');
            const target = document.getElementById(id);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        };

        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('navHubDropdown');
            const btn = document.getElementById('navHubToggleBtn');
            if (dropdown && dropdown.classList.contains('active')) {
                if (!dropdown.contains(e.target) && (!btn || !btn.contains(e.target))) {
                    dropdown.classList.remove('active');
                }
            }
        });

        // Attendance Modal Functions
        window.openAttendanceModal = function() {
            const dropdown = document.getElementById('navHubDropdown');
            if (dropdown) dropdown.classList.remove('active');
            const modal = document.getElementById('attendanceModal');
            if (modal) modal.style.display = 'flex';
        };

        window.closeAttendanceModal = function() {
            const modal = document.getElementById('attendanceModal');
            if (modal) modal.style.display = 'none';
        };

        document.getElementById('attendanceModal').addEventListener('click', function(e) {
            if (e.target === this) closeAttendanceModal();
        });

        // Profile Modal Functions
        window.openProfileModal = function(data) {
            const modal = document.getElementById('profileModal');
            const avatarContainer = document.getElementById('mAvatarContainer');
            
            if (data.image_url) {
                avatarContainer.innerHTML = `<div class="avatar-wrapper"><img src="${data.image_url}" class="profile-avatar"></div>`;
            } else {
                const emoji = data.emoji || (data.role === 'teacher' ? '👨‍🏫' : '🎓');
                avatarContainer.innerHTML = `<div class="emoji-avatar-wrapper" style="width: 100px; height: 100px;"><div class="emoji-avatar" style="font-size: 3.5rem;">${emoji}</div></div>`;
            }

            document.getElementById('mName').textContent = data.name;
            document.getElementById('mDesig').textContent = data.designation_or_batch + ' (' + (data.attendance_pct || 95) + '% Attd)';
            
            const badgeEl = document.getElementById('mBadge');
            if (data.badge) {
                badgeEl.style.display = 'inline-block';
                badgeEl.className = 'profile-badge-pill ' + (data.role === 'teacher' ? 'badge-pill-teacher' : 'badge-pill-student');
                badgeEl.innerHTML = (data.role === 'teacher' ? '👨‍🏫 ' : '🎓 ') + data.badge;
            } else {
                badgeEl.style.display = 'none';
            }

            document.getElementById('mBio').textContent = data.bio || 'No detailed biography provided.';

            const skillsEl = document.getElementById('mSkills');
            skillsEl.innerHTML = '';
            if (data.skills_or_achievements) {
                data.skills_or_achievements.split(',').forEach(skill => {
                    const tag = document.createElement('span');
                    tag.className = 'skill-tag';
                    tag.textContent = skill.trim();
                    skillsEl.appendChild(tag);
                });
            }

            const contactEl = document.getElementById('mContact');
            let contactText = 'Specialization: ' + (data.subject_or_target || 'N/A');
            if (data.email) contactText += ' | Email: ' + data.email;
            if (data.phone_or_social) contactText += ' | Contact: ' + data.phone_or_social;
            contactEl.textContent = contactText;

            modal.style.display = 'flex';
        };

        window.closeProfileModal = function() {
            document.getElementById('profileModal').style.display = 'none';
        };

        document.getElementById('profileModal').addEventListener('click', function(e) {
            if (e.target === this) closeProfileModal();
        });
    </script>
    <script src="js/tech-bg.js"></script>
</body>
</html>
