<?php
include 'config.php';
if (!isLoggedIn()) {
    header("Location: auth.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$type = isset($_GET['type']) ? $_GET['type'] : 'thoughts';

// Обработка выполнения цели
if (isset($_POST['action']) && $_POST['action'] == 'complete_goal') {
    $stmt = $conn->prepare("UPDATE goals SET status = 'achieved', time_achieved = NOW() WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $_POST['goal_id'], $user_id);
    $stmt->execute();
    header("Location: history.php?type=goals");
    exit;
}

// Получение данных в зависимости от типа
switch($type) {
    case 'thoughts':
        $title = "История мыслей";
        $result = $conn->prepare("SELECT * FROM thoughts WHERE user_id = ? ORDER BY time DESC");
        $result->bind_param("i", $user_id);
        $result->execute();
        $items = $result->get_result();
        break;
        
    case 'achievements':
        $title = "История достижений";
        $result = $conn->prepare("SELECT * FROM achievements WHERE user_id = ? ORDER BY time DESC");
        $result->bind_param("i", $user_id);
        $result->execute();
        $items = $result->get_result();
        break;
        
    case 'goals':
        $title = "История целей";
        $result = $conn->prepare("SELECT * FROM goals WHERE user_id = ? ORDER BY status, deadline DESC");
        $result->bind_param("i", $user_id);
        $result->execute();
        $items = $result->get_result();
        break;
        
    default:
        $title = "История мыслей";
        $result = $conn->prepare("SELECT * FROM thoughts WHERE user_id = ? ORDER BY time DESC");
        $result->bind_param("i", $user_id);
        $result->execute();
        $items = $result->get_result();
        break;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой дневник - <?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .history-nav {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid #e8f5e9;
            padding-bottom: 1rem;
        }
        
        .history-nav a {
            padding: 0.5rem 1rem;
            text-decoration: none;
            color: #2d5016;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        .history-nav a.active {
            background: #4caf50;
            color: white;
        }
        
        .history-nav a:hover {
            background: #e8f5e9;
        }
        
        .entry-item {
            background: #f8fdf8;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            border-left: 4px solid #4caf50;
        }
        
        .entry-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .entry-theme {
            font-weight: bold;
            color: #2d5016;
            font-size: 1.2rem;
            margin: 0;
        }
        
        .entry-date {
            color: #666;
            font-size: 0.9rem;
            text-align: right;
        }
        
        .entry-content {
            color: #333;
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        .expandable {
            position: relative;
            overflow: hidden;
        }
        
        .expandable.collapsed {
            max-height: 80px;
        }
        
        .expandable.collapsed::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 30px;
            background: linear-gradient(transparent, #f8fdf8);
        }
        
        .expand-btn {
            background: #4caf50;
            color: white;
            border: none;
            padding: 0.3rem 0.8rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            margin-top: 0.5rem;
            transition: background-color 0.3s;
        }
        
        .expand-btn:hover {
            background: #3d8b40;
        }
        
        .goal-item.achieved {
            border-left-color: #8bc34a;
            background: #f0f8f0;
        }
        
        .goal-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e8f5e9;
        }
        
        .goal-deadline {
            color: #e67c73;
            font-weight: bold;
        }
        
        .goal-completed {
            color: #2e7d32;
            font-weight: bold;
        }
        
        .empty-message {
            text-align: center;
            color: #666;
            padding: 3rem;
            font-style: italic;
            background: #f8fdf8;
            border-radius: 8px;
        }
        
        .items-count {
            color: #666;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>📖 Мой личный дневник</h1>
            <nav>
                <a href="diary.php" class="nav-link">Дневник</a>
                <a href="history.php" class="nav-link active">История</a>
                <a href="profile.php" class="nav-link">Профиль</a>
                <a href="logout.php" class="nav-link">Выход</a>
            </nav>
        </header>

        <main>
            <h2><?php echo $title; ?></h2>
            
            <div class="history-nav">
                <a href="history.php?type=thoughts" class="<?php echo $type == 'thoughts' ? 'active' : ''; ?>">💭 Мысли</a>
                <a href="history.php?type=achievements" class="<?php echo $type == 'achievements' ? 'active' : ''; ?>">🏆 Достижения</a>
                <a href="history.php?type=goals" class="<?php echo $type == 'goals' ? 'active' : ''; ?>">🎯 Цели</a>
            </div>
            
            <div class="items-count">
                Всего записей: <?php echo $items->num_rows; ?>
            </div>
            
            <div class="history-list">
                <?php if ($items->num_rows > 0): ?>
                    <?php while($item = $items->fetch_assoc()): ?>
                        <?php if ($type == 'thoughts'): ?>
                            <div class="entry-item">
                                <div class="entry-header">
                                    <h3 class="entry-theme"><?php echo htmlspecialchars($item['theme']); ?></h3>
                                    <div class="entry-date"><?php echo date('d.m.Y в H:i', strtotime($item['time'])); ?></div>
                                </div>
                                <div class="entry-content expandable <?php echo strlen($item['text']) > 200 ? 'collapsed' : ''; ?>" 
                                     id="thought-<?php echo $item['id']; ?>">
                                    <?php echo nl2br(htmlspecialchars($item['text'])); ?>
                                </div>
                                <?php if (strlen($item['text']) > 200): ?>
                                    <button class="expand-btn" onclick="toggleExpand('thought-<?php echo $item['id']; ?>', this)">
                                        Развернуть
                                    </button>
                                <?php endif; ?>
                            </div>
                            
                        <?php elseif ($type == 'achievements'): ?>
                            <div class="entry-item">
                                <div class="entry-header">
                                    <h3 class="entry-theme"><?php echo htmlspecialchars($item['theme']); ?></h3>
                                    <div class="entry-date"><?php echo date('d.m.Y в H:i', strtotime($item['time'])); ?></div>
                                </div>
                                <div class="entry-content expandable <?php echo strlen($item['description']) > 200 ? 'collapsed' : ''; ?>" 
                                     id="achievement-<?php echo $item['id']; ?>">
                                    <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                                </div>
                                <?php if (strlen($item['description']) > 200): ?>
                                    <button class="expand-btn" onclick="toggleExpand('achievement-<?php echo $item['id']; ?>', this)">
                                        Развернуть
                                    </button>
                                <?php endif; ?>
                            </div>
                            
                        <?php elseif ($type == 'goals'): ?>
                            <div class="entry-item goal-item <?php echo $item['status']; ?>">
                                <div class="entry-content expandable <?php echo strlen($item['goal']) > 200 ? 'collapsed' : ''; ?>" 
                                     id="goal-<?php echo $item['id']; ?>">
                                    <?php echo nl2br(htmlspecialchars($item['goal'])); ?>
                                </div>
                                <?php if (strlen($item['goal']) > 200): ?>
                                    <button class="expand-btn" onclick="toggleExpand('goal-<?php echo $item['id']; ?>', this)">
                                        Развернуть
                                    </button>
                                <?php endif; ?>
                                
                                <div class="goal-meta">
                                    <div>
                                        <?php if($item['deadline']): ?>
                                            <span class="goal-deadline">
                                                📅 До: <?php echo date('d.m.Y в H:i', strtotime($item['deadline'])); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <?php if($item['status'] == 'achieved'): ?>
                                            <span class="goal-completed">
                                                ✅ Достигнуто: <?php echo date('d.m.Y в H:i', strtotime($item['time_achieved'])); ?>
                                            </span>
                                        <?php else: ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="complete_goal">
                                                <input type="hidden" name="goal_id" value="<?php echo $item['id']; ?>">
                                                <button type="submit" class="btn-success">Отметить выполненной</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-message">
                        <?php if ($type == 'thoughts'): ?>
                            У вас пока нет записанных мыслей.
                        <?php elseif ($type == 'achievements'): ?>
                            У вас пока нет достижений.
                        <?php elseif ($type == 'goals'): ?>
                            У вас пока нет целей.
                        <?php endif; ?>
                        <br><a href="diary.php" style="color: #4caf50;">Вернуться к добавлению записей</a>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function toggleExpand(elementId, button) {
            const element = document.getElementById(elementId);
            if (element.classList.contains('collapsed')) {
                element.classList.remove('collapsed');
                button.textContent = 'Свернуть';
            } else {
                element.classList.add('collapsed');
                button.textContent = 'Развернуть';
            }
        }
        
        // Автоматически разворачиваем при клике на свернутый текст
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.expandable.collapsed').forEach(function(element) {
                element.addEventListener('click', function() {
                    const button = this.nextElementSibling;
                    if (button && button.classList.contains('expand-btn')) {
                        toggleExpand(this.id, button);
                    }
                });
            });
        });
    </script>
</body>
</html>