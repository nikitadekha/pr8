<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PR8 - Успішність</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; margin: 0; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .nav { margin-bottom: 15px; }
        .nav a { text-decoration: none; background: #1877f2; color: white; padding: 8px 14px; border-radius: 4px; margin-right: 5px; font-size: 14px; }
        .box { background: white; padding: 15px; margin-bottom: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); width: 100%; max-width: 750px; box-sizing: border-box; }
        h3 { margin-top: 0; color: #1877f2; }
        input, select { padding: 6px; width: 100%; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; background: white; }
        .form-add input, .form-add select { margin-bottom: 10px; padding: 8px; }
        button, input[type="submit"] { background: #1877f2; color: white; border: none; padding: 7px 12px; border-radius: 4px; cursor: pointer; width: auto; }
        button.del { background: #e53935; }
        button.upd { background: #43a047; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f7f8fa; }
        .search-bar { display: flex; gap: 8px; }
    </style>
</head>
<body>

    <div class="nav">
        <a href="/pr8/index.php/students">Студенти</a>
        <a href="/pr8/index.php/subjects">Предмети</a>
        <a href="/pr8/index.php/uspishnist">Успішність</a>
    </div>

    <div class="box">
        <h3>Додати оцінку</h3>
        <form class="form-add" action="/pr8/index.php/uspishnist/add" method="POST">
            <select name="student_id" required>
                <option value="" disabled selected>Оберіть студента</option>
                <?php if (!empty($students)) {
                    foreach ($students as $st) { ?>
                        <option value="<?php echo $st['id']; ?>"><?php echo htmlspecialchars($st['name']); ?></option>
                    <?php }
                } ?>
            </select>

            <select name="subject_id" required>
                <option value="" disabled selected>Оберіть предмет</option>
                <?php if (!empty($subjects)) {
                    foreach ($subjects as $sb) { ?>
                        <option value="<?php echo $sb['id']; ?>"><?php echo htmlspecialchars($sb['name']); ?></option>
                    <?php }
                } ?>
            </select>

            <input type="number" name="mark" placeholder="Оцінка (1-100)" min="1" max="100" required>
            <input type="submit" value="Зберегти">
        </form>
    </div>

    <div class="box">
        <h3>Пошук записів</h3>
        <form class="search-bar" action="/pr8/index.php/uspishnist" method="GET">
            <input type="text" name="search" placeholder="Введіть ім'я студента або назву предмету..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit">Знайти</button>
            <?php if (!empty($_GET['search'])) { ?>
                <a href="/pr8/index.php/uspishnist" style="padding: 7px 12px; background: #777; color: white; text-decoration: none; border-radius: 4px;">Скинути</a>
            <?php } ?>
        </form>
    </div>

    <?php if (!empty($records)) { ?>
    <div class="box">
        <h3>Журнал успішності</h3>
        <form method="POST" action="/pr8/index.php/uspishnist/actions">
            <table>
                <tr>
                    <th>Студент</th>
                    <th>Предмет</th>
                    <th style="width: 80px;">Оцінка</th>
                    <th>Дії</th>
                </tr>
                <?php foreach ($records as $r) { 
                    $id = $r['id']; ?>
                    <tr>
                        <td>
                            <select name="student_id[<?php echo $id; ?>]">
                                <?php foreach ($students as $st) { ?>
                                    <option value="<?php echo $st['id']; ?>" <?php if ($st['id'] == $r['student_id']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($st['name']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </td>
                        <td>
                            <select name="subject_id[<?php echo $id; ?>]">
                                <?php foreach ($subjects as $sb) { ?>
                                    <option value="<?php echo $sb['id']; ?>" <?php if ($sb['id'] == $r['subject_id']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($sb['name']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </td>
                        <td>
                            <input type="number" name="mark[<?php echo $id; ?>]" value="<?php echo $r['mark']; ?>" min="1" max="100" required>
                        </td>
                        <td style="white-space: nowrap;">
                            <button type="submit" class="upd" name="update" value="<?php echo $id; ?>">Update</button>
                            <button type="submit" class="del" name="delete" value="<?php echo $id; ?>">Delete</button>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </form>
    </div>
    <?php } ?>

</body>
</html>