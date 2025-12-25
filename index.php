<?php include 'db.php'; ?>

<?php
// Обработка удаления записи
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM registrations WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php#registrations');
    exit;
}

// Обработка записи на тренировку
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['training_id'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $training_id = (int)$_POST['training_id'];

    $error_message = '';
    $success_message = '';

    if (empty($name)) {
        $error_message = "Заполните все поля";
    } elseif (empty($phone)) {
        $error_message = "Заполните все поля";
    } else {
        // Простая валидация телефона: убираем всё кроме цифр
        $clean_phone = preg_replace('/[^0-9]/', '', $phone);

        // Должен быть 10 или 11 цифр, и начинаться с 7 или 8
        if (strlen($clean_phone) == 11 && ($clean_phone[0] == '7' || $clean_phone[0] == '8')) {
            // Всё ок — приводим к формату +7...
            if ($clean_phone[0] == '8') {
                $clean_phone = '7' . substr($clean_phone, 1);
            }
            $phone_for_db = '+' . $clean_phone;

            $stmt = $pdo->prepare("INSERT INTO registrations (training_id, name, phone) VALUES (?, ?, ?)");
            $stmt->execute([$training_id, $name, $phone_for_db]);
            $success_message = "Вы успешно записаны!";
        } elseif (strlen($clean_phone) == 10) {
            // Если ввели без кода страны — считаем, что российский
            $phone_for_db = '+7' . $clean_phone;

            $stmt = $pdo->prepare("INSERT INTO registrations (training_id, name, phone) VALUES (?, ?, ?)");
            $stmt->execute([$training_id, $name, $phone_for_db]);
            $success_message = "Вы успешно записаны!";
        } else {
            $error_message = "Неверный формат телефона. Пример: +79991234567 или 89991234567";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Дом спорта • г. Белово</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <style>
        body {
            background: linear-gradient(to bottom, #f0f4f8, #d9e2ec);
            min-height: 100vh;
        }
        .hero {
            background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('https://images.unsplash.com/photo-1512941675423-6b1bcff2da69?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 180px 0;
            text-align: center;
        }
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .section-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.12);
            transition: all 0.4s ease;
        }
        .section-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(67, 97, 238, 0.25);
        }
        .section-img {
            height: 300px;
            object-fit: cover;
            transition: transform 0.5s;
        }
        .section-card:hover .section-img {
            transform: scale(1.08);
        }
        .schedule-list {
            list-style: none;
            padding: 0;
            margin: 20px 0 0;
        }
        .schedule-list li {
            padding: 14px 0;
            border-bottom: 1px dashed #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn-primary {
            background: linear-gradient(135deg, #4361ee, #3f37c9);
            border: none;
            border-radius: 16px;
            padding: 10px 24px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #3a56d4, #3b32b8);
            transform: translateY(-2px);
        }
        .btn-danger {
            border-radius: 12px;
        }
        .tab-content {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            margin-top: 30px;
        }
        footer {
            background: #1e293b;
            color: #cbd5e1;
            padding: 80px 0 40px;
            margin-top: 100px;
        }
        .table {
            border-radius: 16px;
            overflow: hidden;
        }
        .table thead {
            background: linear-gradient(135deg, #4361ee, #3f37c9);
            color: white;
        }
    </style>
</head>
<body>

    <!-- Навигация -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="#">
                <i data-lucide="dumbbell" class="text-primary"></i> Дом спорта
            </a>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <h1 class="display-2 fw-bold mb-4">Дом спорта</h1>
            <p class="lead fs-3 mb-5">г. Белово, ул. Чкалова, 33</p>
            <p class="fs-4 mb-5">Спортивные секции для детей и подростков</p>
            <a href="#sections" class="btn btn-primary btn-lg px-5 py-3 shadow-lg">
                <i data-lucide="calendar-check"></i> Выбрать секцию
            </a>
        </div>
    </section>

    <!-- Вкладки -->
    <div class="container mt-5 pt-5">
        <ul class="nav nav-tabs justify-content-center mb-5" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fs-5 fw-semibold" id="sections-tab" data-bs-toggle="tab" data-bs-target="#sections" type="button">
                    <i data-lucide="trophy"></i> Секции и расписание
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fs-5 fw-semibold" id="registrations-tab" data-bs-toggle="tab" data-bs-target="#registrations" type="button">
                    <i data-lucide="users"></i> Записавшиеся
                </button>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">
            <!-- Вкладка: Секции -->
            <div class="tab-pane fade show active" id="sections">
                <div class="row g-4">
                    <?php
                    $sections_stmt = $pdo->query("SELECT DISTINCT name FROM trainings ORDER BY name");
                    $sections = $sections_stmt->fetchAll(PDO::FETCH_COLUMN);

                    $images = [
                        'Лёгкая атлетика' => 'https://sport.insure/upload/iblock/662/6629eb8fc70e94a01987ac5a021377b7.jpg?w=800&q=80',
                        'Тяжёлая атлетика' => 'https://images.mentoday.ru/upload/img_cache/999/9999b89f274cc7e63a02b590510023ac_ce_2316x1544x0x79.jpg?w=800&q=80',
                        'Велоспорт' => 'https://www.velostrana.ru/upload/manager/filatenkova/galery/222.jpg?w=800&q=80',
                        'Футбол' => 'https://img.freepik.com/premium-photo/kids-playing-soccer-football-exercise-green-grass-field_34141-672.jpg?w=800&q=80',
                        'Баскетбол' => 'https://static.tildacdn.com/tild6364-3335-4535-b363-336338303939/IMG_0633.jpg?w=800&q=80',
                        'Бокс' => 'https://i.ytimg.com/vi/EWlliSle2w8/hq720.jpg?w=800&q=80',
                        'Карате' => 'https://static.tildacdn.com/tild6463-3932-4333-b565-356164383237/kihon-v-karte.jpg?w=800&q=80',
                        'Волейбол' => 'https://i.ytimg.com/vi/HH1AnQvNRXU/maxresdefault.jpg?w=800&q=80',
                        'Вольная борьба' => 'https://sportstyle-shop.com/upload/resize_cache/webp/iblock/557/ztm903xwy5299mldovaumaf3438jr1w2.webp?w=800&q=80',
                    ];

                    foreach ($sections as $section_name) {
                        $img = $images[$section_name] ?? 'https://via.placeholder.com/800x600?text=Секция';
                        $stmt = $pdo->prepare("SELECT * FROM trainings WHERE name = ? ORDER BY day, time");
                        $stmt->execute([$section_name]);
                        $trainings = $stmt->fetchAll();
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card section-card h-100">
                            <img src="<?= $img ?>" class="card-img-top section-img" alt="<?= htmlspecialchars($section_name) ?>">
                            <div class="card-body d-flex flex-column">
                                <h3 class="card-title text-primary fw-bold"><?= htmlspecialchars($section_name) ?></h3>
                                <ul class="schedule-list mt-auto">
                                    <?php foreach ($trainings as $train) {
                                        $time = date('H:i', strtotime($train['time']));
                                        $coach = $train['coach'] ? 'Тренер: ' . htmlspecialchars($train['coach']) : '';
                                    ?>
                                    <li>
                                        <div>
                                            <strong><?= $train['day'] ?> в <?= $time ?></strong><br>
                                            <small class="text-muted"><?= $coach ?></small>
                                        </div>
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registerModal"
                                                onclick="setTraining(<?= $train['id'] ?>, '<?= addslashes($section_name) ?> — <?= $train['day'] ?> <?= $time ?>')">
                                            Записаться
                                        </button>
                                    </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>

            <!-- Вкладка: Записавшиеся -->
            <div class="tab-pane fade" id="registrations">
                <h2 class="text-center mb-5 fw-bold display-5 text-primary">
                    Записавшиеся на тренировки
                </h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Имя</th>
                                <th>Телефон</th>
                                <th>Тренировка</th>
                                <th>Дата записи</th>
                                <th>Действие</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("SELECT r.id, r.name, r.phone, r.date, t.name AS section, t.day, t.time 
                                                 FROM registrations r 
                                                 JOIN trainings t ON r.training_id = t.id 
                                                 ORDER BY r.date DESC");
                            if ($stmt->rowCount() == 0): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">Пока никто не записался</td>
                                </tr>
                            <?php else:
                                while ($row = $stmt->fetch()) {
                                    $date = date('d.m.Y H:i', strtotime($row['date']));
                                    $time = date('H:i', strtotime($row['time']));
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                <td><?= htmlspecialchars($row['section']) ?> <br><small class="text-muted">(<?= $row['day'] ?> <?= $time ?>)</small></td>
                                <td><?= $date ?></td>
                                <td>
                                    <a href="?delete=<?= $row['id'] ?>#registrations" class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Удалить эту запись?')">
                                        Удалить
                                    </a>
                                </td>
                            </tr>
                            <?php } endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно записи -->
    <div class="modal fade" id="registerModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 shadow-lg">
                <div class="modal-header border-0 text-center d-block bg-primary text-white">
                    <h5 class="modal-title fs-3 fw-bold">Запись на тренировку</h5>
                </div>
                <div class="modal-body p-5">
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success text-center fs-5"><?= $success_message ?></div>
                    <?php endif; ?>
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger text-center fs-5"><?= $error_message ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="training_id" id="training_id">
                        <div class="mb-4">
                            <label class="form-label fw-bold fs-5">Выбранная тренировка</label>
                            <div class="form-control bg-light fs-5 text-primary fw-semibold" id="selected_training">—</div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Ваше имя</label>
                            <input type="text" name="name" class="form-control form-control-lg" value="<?= htmlspecialchars($name ?? '') ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Телефон</label>
                            <input type="text" name="phone" class="form-control form-control-lg" placeholder="+7 (999) 123-45-67" value="<?= htmlspecialchars($phone ?? '') ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow">
                            Отправить заявку
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h4 class="fw-bold mb-3">Дом спорта</h4>
                    <p class="mb-1">г. Белово, ул. Чкалова, 33</p>
                    <p>ДЮСШ №1</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-1"><i data-lucide="phone" class="me-2"></i> +7 (38452) 6-12-31</p>
                    <p class="mb-1"><i data-lucide="mail" class="me-2"></i> dush-1@yandex.ru</p>
                    <p><i data-lucide="map-pin" class="me-2"></i> Белово, Кемеровская область — Кузбасс</p>
                </div>
            </div>
            <hr class="my-5">
            <p class="text-center mb-0">© 2025 Дом спорта. Все права защищены.</p>
        </div>
    </footer>

    <script>
        function setTraining(id, name) {
            document.getElementById('training_id').value = id;
            document.getElementById('selected_training').textContent = name;
        }

        lucide.createIcons();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>