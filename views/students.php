<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PR8 - Студенти</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; margin: 0; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .nav { margin-bottom: 15px; }
        .nav a { text-decoration: none; background: #1877f2; color: white; padding: 8px 14px; border-radius: 4px; margin-right: 5px; font-size: 14px; }
        .box { background: white; padding: 15px; margin-bottom: 15px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); width: 100%; max-width: 700px; box-sizing: border-box; }
        h3 { margin-top: 0; color: #1877f2; }
        input, select { padding: 6px; width: 100%; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; background: white; }
        .form-add input, .form-add select { margin-bottom: 10px; padding: 8px; }
        input[type="submit"], button { background: #1877f2; color: white; border: none; padding: 7px 12px; border-radius: 4px; cursor: pointer; width: auto; }
        button.del { background: #e53935; }
        button.upd { background: #43a047; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f7f8fa; }
    </style>
</head>
<body>

    <div class="nav">
        <a href="/pr8/index.php/students">Студенти</a>
        <a href="/pr8/index.php/subjects">Предмети</a>
        <a href="/pr8/index.php/uspishnist">Успішність</a>
    </div>

    <div class="box">
        <h3>Додати студента</h3>
        <form class="form-add" action="/pr8/index.php/students/add" method="POST">
            <input type="text" name="name" placeholder="Ім'я студента" required>
            
            <select name="group_id" required>
                <option value="" disabled selected>Оберіть групу</option>
                <?php if (!empty($groups)) {
                    foreach ($groups as $g) { ?>
                        <option value="<?php echo $g['id']; ?>">
                            <?php echo htmlspecialchars($g['name']); ?>
                        </option>
                    <?php }
                } ?>
            </select>

            <input type="submit" value="Відправити">
        </form>
    </div>

    <?php if (!empty($students)) { ?>
    <div class="box">
        <h3>Список студентів</h3>
        <form method="POST" action="/pr8/index.php/students/actions">
            <table>
                <tr>
                    <th>Ім'я</th>
                    <th>Група</th>
                    <th>Дії</th>
                </tr>
                <?php foreach ($students as $s) { 
                    $id = $s['id']; ?>
                    <tr>
                        <td>
                            <input type="text" name="name[<?php echo $id; ?>]" value="<?php echo htmlspecialchars($s['name']); ?>" required>
                        </td>
                        <td>
                            <select name="group_id[<?php echo $id; ?>]">
                                <?php foreach ($groups as $g) { ?>
                                    <option value="<?php echo $g['id']; ?>" <?php if ($g['id'] == $s['group_id']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($g['name']); ?>
                                    </option>
                                <?php } ?>
                            </select>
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