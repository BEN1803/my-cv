<?php 
// 1. Database Connection
$conn = new mysqli("localhost", "root", "", "my_cv");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Fetch Data
// We fetch sections into an array so we can place them specifically in columns
$sections_arr = [];
$sections_query = $conn->query("SELECT * FROM cv_sections ORDER BY section_order");
while($row = $sections_query->fetch_assoc()) {
    $sections_arr[] = $row;
}
$skills = $conn->query("SELECT * FROM skills ORDER BY percentage DESC");

function formatEducation($text) {
    $lines = explode('<br>', $text);
    $html = '<div class="edu-list">';
    foreach ($lines as $line) {
        if (trim($line) == '') continue;
        if (preg_match('/(.*)\((.*)\)/', $line, $matches)) {
            $titleAndSchool = $matches[1];
            $date = $matches[2];
            $parts = explode('-', $titleAndSchool, 2);
            $degree = trim($parts[0]);
            $school = isset($parts[1]) ? trim($parts[1]) : '';

            $html .= '<div class="edu-item">';
            $html .= '<div class="edu-header"><span class="qualification">' . $degree . '</span>';
            $html .= '<span class="edu-date">' . $date . '</span></div>';
            $html .= '<span class="school-name">' . $school . '</span>';
            $html .= '</div>';
        } else {
            $html .= '<div class="edu-item"><span class="qualification">' . $line . '</span></div>';
        }
    }
    $html .= '</div>';
    return $html;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benjamin Florian | CV</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2563eb;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --bg: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            background: #f1f5f9; /* Subtle background contrast */
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* Paper-like Page Container */
        .page {
            max-width: 1000px;
            margin: 40px auto;
            background: var(--bg);
            padding: 60px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            min-height: 29.7cm; /* A4 Ratio */
        }

        /* Header Styling */
        header {
            border-bottom: 2px solid var(--text-dark);
            padding-bottom: 30px;
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-text h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin: 0;
            letter-spacing: -1px;
            text-transform: uppercase;
        }

        .profile-small {
            width: 100px;
            height: 100px;
            border-radius: 12px;
            object-fit: cover;
        }

        /* Double Column Grid */
        .cv-grid {
            display: grid;
            grid-template-columns: 1fr 300px; /* Main column and Sidebar */
            gap: 50px;
        }

        section { margin-bottom: 35px; }

        h2 {
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 8px;
            margin-bottom: 20px;
            color: var(--primary);
        }

        /* Education Layout */
        .edu-item { margin-bottom: 20px; }
        .edu-header { display: flex; justify-content: space-between; align-items: flex-start; }
        .qualification { font-weight: 700; font-size: 1.05rem; }
        .edu-date { font-weight: 600; font-size: 0.85rem; color: var(--text-muted); }
        .school-name { display: block; font-size: 0.95rem; color: var(--text-muted); }

        /* Skill Styling for Sidebar */
        .skill-list { display: flex; flex-direction: column; gap: 12px; }
        .skill-tag { font-size: 0.9rem; font-weight: 500; }
        .bar-bg { background: #f1f5f9; height: 6px; border-radius: 3px; margin-top: 4px; }
        .bar-fill { height: 100%; background: var(--primary); width: 0; transition: width 1.5s ease; }

        @media (max-width: 850px) {
            .page { padding: 30px; margin: 0; }
            .cv-grid { grid-template-columns: 1fr; }
            header { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

<div class="page">
    <header>
        <div class="header-text">
            <h1>BENJAMIN FLORIAN BENJAMIN</h1>
            <p style="color: var(--primary); font-weight: 600; margin: 5px 0 0 0;">FULL STACK DEVELOPER</p>
        </div>
        <img src="image.jpg" alt="Benjamin Florian" class="profile-small">
    </header>

    <div class="cv-grid">
        <div class="main-col">
            <?php foreach($sections_arr as $row): ?>
                <?php if($row['section_name'] !== 'Profile' && $row['section_name'] !== 'Contact'): ?>
                <section>
                    <h2><?php echo $row['section_name']; ?></h2>
                    <div class="content">
                        <?php 
                        if (trim($row['section_name']) == "Education") {
                            echo formatEducation($row['content']);
                        } else {
                            echo $row['content'];
                        }
                        ?>
                    </div>
                </section>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div class="sidebar">
            <section>
                <h2>Technical Skills</h2>
                <div class="skill-list">
                    <?php while($row = $skills->fetch_assoc()): ?>
                    <div class="skill-item">
                        <div class="skill-tag"><?php echo $row['skill_name']; ?></div>
                        <div class="bar-bg">
                            <div class="bar-fill" style="width: <?php echo $row['percentage']; ?>%"></div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </section>

            <?php foreach($sections_arr as $row): ?>
                <?php if($row['section_name'] == 'Hobbies & Interests'): ?>
                <section>
                    <h2>Interests</h2>
                    <div class="content" style="font-size: 0.9rem;">
                        <?php echo $row['content']; ?>
                    </div>
                </section>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</body>
</html>