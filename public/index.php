<?php
session_start();
require_once dirname(__DIR__) . '/src/bootstrap.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$csrf = $_SESSION['csrf_token'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) ||
        !hash_equals($csrf, $_POST['csrf_token'])) {
        die('Yeu cau khong hop le!');
    }

    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'add_member') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);

        if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $stmt = $pdo->prepare(
                "INSERT INTO members (name, email) VALUES (?, ?)"
            );
            $stmt->execute(array($name, $email));
        }
        header('Location: index.php');
        exit;
    }

    if ($action === 'edit_member') {
        $id = (int)$_POST['id'];
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);

        if ($id > 0 && $name !== '' &&
            filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $stmt = $pdo->prepare(
                "UPDATE members SET name = ?, email = ? WHERE id = ?"
            );
            $stmt->execute(array($name, $email, $id));
        }
        header('Location: index.php');
        exit;
    }

    if ($action === 'delete_member') {
        $stmt = $pdo->prepare("DELETE FROM members WHERE id = ?");
        $stmt->execute(array((int)$_POST['id']));
        header('Location: index.php');
        exit;
    }

    if ($action === 'add_task') {
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $memberId = !empty($_POST['member_id'])
            ? (int)$_POST['member_id'] : null;
        $dueDate = !empty($_POST['due_date'])
            ? $_POST['due_date'] : null;

        if ($title !== '') {
            $stmt = $pdo->prepare(
                "INSERT INTO tasks
                (title, description, member_id, due_date)
                VALUES (?, ?, ?, ?)"
            );
            $stmt->execute(array(
                $title, $description, $memberId, $dueDate
            ));
        }
        header('Location: index.php');
        exit;
    }

    if ($action === 'edit_task') {
        $id = (int)$_POST['id'];
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $memberId = !empty($_POST['member_id'])
            ? (int)$_POST['member_id'] : null;
        $status = $_POST['status'];
        $dueDate = !empty($_POST['due_date'])
            ? $_POST['due_date'] : null;

        $allowedStatus = array('Chưa làm', 'Đang làm', 'Hoàn thành');

        if ($id > 0 && $title !== '' &&
            in_array($status, $allowedStatus, true)) {
            $stmt = $pdo->prepare(
                "UPDATE tasks
                SET title = ?, description = ?, member_id = ?,
                    status = ?, due_date = ?
                WHERE id = ?"
            );
            $stmt->execute(array(
                $title, $description, $memberId,
                $status, $dueDate, $id
            ));
        }
        header('Location: index.php');
        exit;
    }

    if ($action === 'delete_task') {
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute(array((int)$_POST['id']));
        header('Location: index.php');
        exit;
    }
}

$members = $pdo->query(
    "SELECT * FROM members ORDER BY id DESC"
)->fetchAll();

$allowedStatus = array('Chưa làm', 'Đang làm', 'Hoàn thành');
$filter = isset($_GET['status']) ? $_GET['status'] : '';

if (in_array($filter, $allowedStatus, true)) {
    $stmt = $pdo->prepare(
        "SELECT tasks.*, members.name AS member_name
         FROM tasks
         LEFT JOIN members ON tasks.member_id = members.id
         WHERE tasks.status = ?
         ORDER BY tasks.id DESC"
    );
    $stmt->execute(array($filter));
    $tasks = $stmt->fetchAll();
} else {
    $tasks = $pdo->query(
        "SELECT tasks.*, members.name AS member_name
         FROM tasks
         LEFT JOIN members ON tasks.member_id = members.id
         ORDER BY tasks.id DESC"
    )->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý công việc nhóm</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">

<header>
    <h1>QUẢN LÝ CÔNG VIỆC NHÓM</h1>
    <p>Hệ thống quản lý thành viên và phân công công việc</p>
</header>

<section class="card">
    <h2>Thêm thành viên</h2>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
        <input type="hidden" name="action" value="add_member">
        <label>Họ và tên</label>
        <input type="text" name="name" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <button type="submit">Thêm thành viên</button>
    </form>
</section>

<section class="card">
    <h2>Danh sách thành viên</h2>
    <table>
        <tr>
            <th>ID</th><th>Họ tên</th><th>Email</th><th>Thao tác</th>
        </tr>
        <?php foreach ($members as $member): ?>
        <tr>
            <td><?php echo e($member['id']); ?></td>
            <td><?php echo e($member['name']); ?></td>
            <td><?php echo e($member['email']); ?></td>
            <td>
                <details>
                    <summary>Sửa</summary>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                        <input type="hidden" name="action" value="edit_member">
                        <input type="hidden" name="id" value="<?php echo e($member['id']); ?>">
                        <input name="name" value="<?php echo e($member['name']); ?>" required>
                        <input type="email" name="email" value="<?php echo e($member['email']); ?>" required>
                        <button type="submit">Lưu sửa</button>
                    </form>
                </details>
                <form method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa?');">
                    <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                    <input type="hidden" name="action" value="delete_member">
                    <input type="hidden" name="id" value="<?php echo e($member['id']); ?>">
                    <button class="delete" type="submit">Xóa</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (count($members) === 0): ?>
        <tr><td colspan="4">Chưa có thành viên nào.</td></tr>
        <?php endif; ?>
    </table>
</section>

<section class="card">
    <h2>Thêm công việc</h2>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
        <input type="hidden" name="action" value="add_task">
        <label>Tên công việc</label>
        <input type="text" name="title" required>
        <label>Mô tả</label>
        <textarea name="description"></textarea>
        <label>Giao cho thành viên</label>
        <select name="member_id">
            <option value="">Chưa phân công</option>
            <?php foreach ($members as $member): ?>
            <option value="<?php echo e($member['id']); ?>">
                <?php echo e($member['name']); ?>
            </option>
            <?php endforeach; ?>
        </select>
        <label>Hạn hoàn thành</label>
        <input type="date" name="due_date">
        <button type="submit">Thêm công việc</button>
    </form>
</section>

<section class="card">
    <h2>Danh sách công việc</h2>
    <form method="GET">
        <label>Lọc theo trạng thái</label>
        <select name="status" onchange="this.form.submit()">
            <option value="">Tất cả</option>
            <?php foreach ($allowedStatus as $status): ?>
            <option value="<?php echo e($status); ?>"
                <?php echo $filter === $status ? 'selected' : ''; ?>>
                <?php echo e($status); ?>
            </option>
            <?php endforeach; ?>
        </select>
    </form>

    <table>
        <tr>
            <th>ID</th><th>Công việc</th><th>Người thực hiện</th>
            <th>Trạng thái</th><th>Hạn</th><th>Thao tác</th>
        </tr>
        <?php foreach ($tasks as $task): ?>
        <tr>
            <td><?php echo e($task['id']); ?></td>
            <td>
                <strong><?php echo e($task['title']); ?></strong><br>
                <?php echo e($task['description']); ?>
            </td>
            <td><?php echo e($task['member_name'] ? $task['member_name'] : 'Chưa phân công'); ?></td>
            <td><?php echo e($task['status']); ?></td>
            <td>
                <?php echo e($task['due_date']); ?>
                <?php if (!empty($task['due_date']) &&
                    $task['due_date'] < date('Y-m-d') &&
                    $task['status'] !== 'Hoàn thành'): ?>
                    <span class="overdue">QUÁ HẠN</span>
                <?php endif; ?>
            </td>
            <td>
                <details>
                    <summary>Sửa</summary>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                        <input type="hidden" name="action" value="edit_task">
                        <input type="hidden" name="id" value="<?php echo e($task['id']); ?>">
                        <label>Tên công việc</label>
                        <input name="title" value="<?php echo e($task['title']); ?>" required>
                        <label>Mô tả</label>
                        <textarea name="description"><?php echo e($task['description']); ?></textarea>
                        <label>Người thực hiện</label>
                        <select name="member_id">
                            <option value="">Chưa phân công</option>
                            <?php foreach ($members as $member): ?>
                            <option value="<?php echo e($member['id']); ?>"
                                <?php echo (int)$task['member_id'] === (int)$member['id'] ? 'selected' : ''; ?>>
                                <?php echo e($member['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <label>Trạng thái</label>
                        <select name="status">
                            <?php foreach ($allowedStatus as $status): ?>
                            <option value="<?php echo e($status); ?>"
                                <?php echo $task['status'] === $status ? 'selected' : ''; ?>>
                                <?php echo e($status); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <label>Hạn hoàn thành</label>
                        <input type="date" name="due_date" value="<?php echo e($task['due_date']); ?>">
                        <button type="submit">Lưu thay đổi</button>
                    </form>
                </details>
                <form method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa công việc?');">
                    <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                    <input type="hidden" name="action" value="delete_task">
                    <input type="hidden" name="id" value="<?php echo e($task['id']); ?>">
                    <button class="delete" type="submit">Xóa</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (count($tasks) === 0): ?>
        <tr><td colspan="6">Chưa có công việc nào.</td></tr>
        <?php endif; ?>
    </table>
</section>

<footer>
    <p>Lab 7 - PHP và MySQL | Quản lý công việc nhóm</p>
</footer>

</div>
</body>
</html>
