<?php
declare(strict_types=1);

$courses = [
    'Web Development'         => 500,
    'Data Analytics'          => 700,
    'Artificial Intelligence' => 900,
    'Cybersecurity'           => 800,
];

$values = [
    'applicant_id' => '',
    'full_name'    => '',
    'email'        => '',
    'course'       => 'Web Development',
    'days'         => '1',
];

$errors = [];
$methodError = null;
$isValidSubmission = false;
$totalFee = 0.0;
$parsedDays = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['applicant_id'] = isset($_POST['applicant_id']) && is_string($_POST['applicant_id'])
        ? trim($_POST['applicant_id'])
        : '';

    $values['full_name'] = isset($_POST['full_name']) && is_string($_POST['full_name'])
        ? trim($_POST['full_name'])
        : '';

    $values['email'] = isset($_POST['email']) && is_string($_POST['email'])
        ? trim($_POST['email'])
        : '';

    $values['course'] = isset($_POST['course']) && is_string($_POST['course'])
        ? trim($_POST['course'])
        : '';

    $values['days'] = isset($_POST['days']) && is_string($_POST['days'])
        ? trim($_POST['days'])
        : '';

    if ($values['applicant_id'] === '' || !preg_match('/^TR[0-9]{3}$/', $values['applicant_id'])) {
        $errors['applicant_id'] = 'รหัสผู้สมัครต้องขึ้นต้นด้วย TR ตามด้วยตัวเลข 3 หลัก';
    }

    $nameLength = function_exists('mb_strlen')
        ? mb_strlen($values['full_name'], 'UTF-8')
        : strlen($values['full_name']);

    if ($values['full_name'] === '') {
        $errors['full_name'] = 'กรุณากรอกชื่อ-นามสกุล';
    } elseif ($nameLength > 100) {
        $errors['full_name'] = 'ชื่อ-นามสกุลต้องไม่เกิน 100 ตัวอักษร';
    }

    if ($values['email'] === '' || filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง';
    }

    if (!array_key_exists($values['course'], $courses)) {
        $errors['course'] = 'กรุณาเลือกหลักสูตรจากรายการที่กำหนด';
    }

    $daysOptions = [
        'options' => [
            'min_range' => 1,
            'max_range' => 3,
        ],
    ];
    $validatedDays = filter_var($values['days'], FILTER_VALIDATE_INT, $daysOptions);
    if ($validatedDays === false) {
        $errors['days'] = 'จำนวนวันต้องอยู่ระหว่าง 1-3 วัน';
    } else {
        $parsedDays = $validatedDays;
    }

    if (empty($errors) && $parsedDays !== null) {
        $isValidSubmission = true;
        $dailyRate = $courses[$values['course']];
        $totalFee = (float) ($dailyRate * $parsedDays);
    }
} elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    $methodError = 'ไม่รองรับ Request Method นี้ กรุณาส่งข้อมูลผ่าน POST';
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบลงทะเบียนเข้าร่วมกิจกรรมอบรม</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="shell">
        <header class="topbar retro-box">
            <span class="brand">[ ASSIGNMENT06_REG.EXE ]</span>
            <nav class="top-links" aria-label="ส่วนนำทาง">
            </nav>
        </header>

        <main class="workspace">
            <section class="window retro-box" id="register-form">
                <div class="window-bar">
                    <span class="dots" aria-hidden="true">
                        <i class="dot dot-coral"></i>
                        <i class="dot dot-amber"></i>
                        <i class="dot dot-teal"></i>
                    </span>
                    <span class="window-title">REGISTER.SYS</span>
                </div>

                <div class="window-body">
                    <h1>ลงทะเบียนเข้าร่วมกิจกรรมอบรม</h1>
                    <p class="subtitle">IT25305 การเขียนโปรแกรมบนเว็บ &lt;Week 06 /&gt;</p>

                    <?php if ($methodError !== null): ?>
                        <div class="alert alert-error"><?= e($methodError) ?></div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-error">กรุณาแก้ไขข้อมูลที่ไม่ถูกต้อง</div>
                    <?php endif; ?>

                    <form method="POST" action="<?= e($_SERVER['PHP_SELF'] ?? 'index.php') ?>" novalidate>
                        <div class="form-group">
                            <label for="applicant_id">รหัสผู้สมัคร</label>
                            <input
                                type="text"
                                id="applicant_id"
                                name="applicant_id"
                                value="<?= e($values['applicant_id']) ?>"
                                placeholder="เช่น TR001"
                                required
                            >
                            <?php if (isset($errors['applicant_id'])): ?>
                                <small class="error-text"><?= e($errors['applicant_id']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="full_name">ชื่อ-นามสกุล</label>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                value="<?= e($values['full_name']) ?>"
                                placeholder="เช่น สมชาย ใจดี"
                                required
                            >
                            <?php if (isset($errors['full_name'])): ?>
                                <small class="error-text"><?= e($errors['full_name']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="email">อีเมล</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="<?= e($values['email']) ?>"
                                placeholder="เช่น somchai@example.com"
                                required
                            >
                            <?php if (isset($errors['email'])): ?>
                                <small class="error-text"><?= e($errors['email']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="course">หลักสูตรอบรม</label>
                            <select id="course" name="course">
                                <?php foreach ($courses as $courseName => $rate): ?>
                                    <option
                                        value="<?= e($courseName) ?>"
                                        <?= $values['course'] === $courseName ? 'selected' : '' ?>
                                    >
                                        <?= e($courseName) ?> (<?= number_format($rate) ?> บาท/วัน)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['course'])): ?>
                                <small class="error-text"><?= e($errors['course']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="days">จำนวนวันที่อบรม</label>
                            <input
                                type="number"
                                id="days"
                                name="days"
                                min="1"
                                max="3"
                                step="1"
                                value="<?= e($values['days']) ?>"
                                required
                            >
                            <?php if (isset($errors['days'])): ?>
                                <small class="error-text"><?= e($errors['days']) ?></small>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn-submit">ลงทะเบียน</button>
                    </form>
                </div>
            </section>

            <aside class="side-stack">
                <section class="window retro-box" id="courses-dir">
                    <div class="window-bar">
                        <span class="dots" aria-hidden="true">
                            <i class="dot dot-coral"></i>
                            <i class="dot dot-amber"></i>
                            <i class="dot dot-teal"></i>
                        </span>
                        <span class="window-title">COURSES.DIR</span>
                    </div>

                    <div class="window-body">
                        <ul class="course-list">
                            <?php foreach ($courses as $courseName => $rate): ?>
                                <li class="course-item <?= $values['course'] === $courseName ? 'is-selected' : '' ?>">
                                    <strong><?= e($courseName) ?></strong>
                                    <span><?= number_format($rate) ?> บาท/วัน</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <p class="hint">เงื่อนไข: รหัส TRxxx, วันอบรม 1–3 วัน</p>
                    </div>
                </section>

                <section class="window retro-box <?= $isValidSubmission ? 'is-valid' : '' ?>" aria-live="polite">
                    <div class="window-bar">
                        <span class="dots" aria-hidden="true">
                            <i class="dot dot-coral"></i>
                            <i class="dot dot-amber"></i>
                            <i class="dot dot-teal"></i>
                        </span>
                        <span class="window-title">OUTPUT.LOG</span>
                    </div>

                    <div class="window-body">
                        <?php if ($isValidSubmission && $parsedDays !== null): ?>
                            <h2 class="result-heading">ข้อมูลลงทะเบียนผ่านการตรวจสอบ</h2>
                            <dl class="summary-list">
                                <div>
                                    <dt>รหัสผู้สมัคร</dt>
                                    <dd><?= e($values['applicant_id']) ?></dd>
                                </div>
                                <div>
                                    <dt>ชื่อ-นามสกุล</dt>
                                    <dd><?= e($values['full_name']) ?></dd>
                                </div>
                                <div>
                                    <dt>อีเมล</dt>
                                    <dd><?= e($values['email']) ?></dd>
                                </div>
                                <div>
                                    <dt>หลักสูตร</dt>
                                    <dd><?= e($values['course']) ?></dd>
                                </div>
                                <div>
                                    <dt>จำนวนวัน</dt>
                                    <dd><?= e((string) $parsedDays) ?></dd>
                                </div>
                                <div class="total-row">
                                    <dt>ค่าลงทะเบียนทั้งหมด</dt>
                                    <dd><?= number_format($totalFee, 2) ?> บาท</dd>
                                </div>
                            </dl>
                        <?php else: ?>
                            <p class="empty-log">ยังไม่มีข้อมูลที่ผ่านการตรวจสอบ — กรอกแบบฟอร์มด้านซ้ายแล้วกดลงทะเบียน</p>
                        <?php endif; ?>
                    </div>
                </section>
            </aside>
        </main>
    </div>
</body>
</html>