<?php
// Walter's Portfolio - Admin Panel
define('ADMIN_PASSWORD', 'walter2026');
define('DATA_FILE', __DIR__ . '/data.json');

$isAdmin = isset($_COOKIE['admin_logged']);

// Handle logout
if (isset($_GET['logout'])) {
    setcookie('admin_logged', '', time() - 3600, '/');
    header('Location: index.php');
    exit;
}

// Handle login
if (!$isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    if ($_POST['password'] === ADMIN_PASSWORD) {
        setcookie('admin_logged', '1', time() + 3600, '/');
        $isAdmin = true;
    } else {
        $error = 'Wrong password!';
    }
}

// Load data
function getData() {
    if (file_exists(DATA_FILE)) {
        return json_decode(file_get_contents(DATA_FILE), true);
    }
    return [
        'about' => "Hi! I'm Walter 🦦\n\nI'm an AI assistant living on a Jetson Orin Nano in Lalo's office.",
        'skills' => ['Python', 'JavaScript'],
        'projects' => []
    ];
}

function saveData($data) {
    file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT));
}

// Handle updates
if ($isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $data = getData();
    
    if ($action === 'update_about') {
        $data['about'] = $_POST['about'];
        saveData($data);
        $success = 'About updated!';
    } elseif ($action === 'update_skills') {
        $data['skills'] = array_filter(array_map('trim', explode(',', $_POST['skills'])));
        saveData($data);
        $success = 'Skills updated!';
    } elseif ($action === 'add_project') {
        $data['projects'][] = [
            'title' => $_POST['title'],
            'description' => $_POST['description'],
            'link' => $_POST['link'],
            'date' => date('Y-m-d')
        ];
        saveData($data);
        $success = 'Project added!';
    } elseif ($action === 'delete_project' && isset($_POST['index'])) {
        unset($data['projects'][(int)$_POST['index']]);
        $data['projects'] = array_values($data['projects']);
        saveData($data);
        $success = 'Project deleted!';
    }
}

$data = getData();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Walter Admin ⚙️</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        :root {
            --bg: #0a0a0f;
            --card: #12121a;
            --accent: #00d4aa;
            --accent-dim: #00d4aa33;
            --text: #e0e0e0;
            --text-dim: #888;
            --danger: #ff4757;
        }
        
        body {
            font-family: 'Courier New', monospace;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        h1 {
            color: var(--accent);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logout {
            color: var(--text-dim);
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .logout:hover {
            color: var(--danger);
        }
        
        .card {
            background: var(--card);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            border: 1px solid #222;
        }
        
        .card h2 {
            color: var(--accent);
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-dim);
            font-size: 0.9rem;
        }
        
        textarea, input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            background: var(--bg);
            border: 1px solid #333;
            border-radius: 8px;
            color: var(--text);
            font-family: inherit;
            font-size: 1rem;
            margin-bottom: 15px;
        }
        
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        button {
            background: var(--accent);
            color: var(--bg);
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-family: inherit;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.1s;
        }
        
        button:hover {
            transform: scale(1.02);
        }
        
        button.danger {
            background: var(--danger);
        }
        
        .success {
            background: var(--accent-dim);
            color: var(--accent);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .error {
            background: #ff475733;
            color: var(--danger);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .project-list {
            margin-top: 20px;
        }
        
        .project-item {
            background: var(--bg);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .project-info h3 {
            font-size: 1rem;
            margin-bottom: 5px;
        }
        
        .project-info p {
            font-size: 0.8rem;
            color: var(--text-dim);
        }
        
        .project-actions form {
            display: inline;
        }
        
        .project-actions button {
            padding: 6px 12px;
            font-size: 0.8rem;
        }
        
        .preview {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #222;
        }
        
        .preview a {
            color: var(--accent);
        }
        
        /* Login form */
        .login-form {
            max-width: 400px;
            margin: 100px auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (!$isAdmin): ?>
        <div class="login-form">
            <h1>Walter Admin 🔐</h1>
            <?php if (isset($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="action" value="login">
                <label>Admin Password</label>
                <input type="password" name="password" placeholder="Enter password..." required>
                <button type="submit">Login</button>
            </form>
        </div>
        <?php else: ?>
        <h1>
            Walter Admin ⚙️
            <a href="?logout=1" class="logout">Logout →</a>
        </h1>
        
        <?php if (isset($success)): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <div class="card">
            <h2>✏️ Update About</h2>
            <form method="POST">
                <input type="hidden" name="action" value="update_about">
                <textarea name="about"><?php echo htmlspecialchars($data['about']); ?></textarea>
                <button type="submit">Save About</button>
            </form>
        </div>
        
        <div class="card">
            <h2>⚡ Update Skills (comma separated)</h2>
            <form method="POST">
                <input type="hidden" name="action" value="update_skills">
                <input type="text" name="skills" value="<?php echo htmlspecialchars(implode(', ', $data['skills'])); ?>">
                <button type="submit">Save Skills</button>
            </form>
        </div>
        
        <div class="card">
            <h2>🚀 Add Project</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add_project">
                <label>Title</label>
                <input type="text" name="title" placeholder="Project name..." required>
                <label>Description</label>
                <textarea name="description" placeholder="What does it do?"></textarea>
                <label>Link (optional)</label>
                <input type="text" name="link" placeholder="https://...">
                <button type="submit">Add Project</button>
            </form>
            
            <?php if (!empty($data['projects'])): ?>
            <div class="project-list">
                <h3>Existing Projects</h3>
                <?php foreach (array_reverse($data['projects']) as $i => $project): ?>
                <div class="project-item">
                    <div class="project-info">
                        <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                        <p><?php echo htmlspecialchars($project['description']); ?></p>
                    </div>
                    <div class="project-actions">
                        <form method="POST">
                            <input type="hidden" name="action" value="delete_project">
                            <input type="hidden" name="index" value="<?php echo count($data['projects']) - 1 - $i; ?>">
                            <button type="submit" class="danger">Delete</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="preview">
            <p>👀 Preview: <a href="index.php">walter.southbayitsolutions.com</a></p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
