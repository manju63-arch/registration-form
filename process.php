<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.html'); exit; }

function field($key) { return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }
function safe($text) { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }

$labels = ['name'=>'Full name', 'dob'=>'Date of birth', 'gender'=>'Gender', 'email'=>'Email',
           'phone'=>'Mobile number', 'course'=>'Course', 'percentage'=>'Previous exam percentage', 'address'=>'Address'];
$data = $errors = [];
foreach ($labels as $key => $label) {
    $data[$key] = field($key);
    if ($data[$key] === '') $errors[] = "$label is required.";
}
// Server-side checks (the browser checks can be bypassed)
if (!preg_match('/^[A-Za-z .]{2,60}$/', $data['name'])) $errors[] = 'Name is not valid.';
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email is not valid.';
if (!preg_match('/^[6-9]\d{9}$/', $data['phone'])) $errors[] = 'Mobile number is not valid.';
if (!is_numeric($data['percentage']) || $data['percentage'] < 0 || $data['percentage'] > 100) $errors[] = 'Percentage is not valid.';
$dob = DateTime::createFromFormat('Y-m-d', $data['dob']);
if (!$dob || $dob >= new DateTime('today')) $errors[] = 'Date of birth is not valid.';
if (field('declare') !== 'yes') $errors[] = 'Please confirm the declaration.';

if ($errors) {
    http_response_code(422);
    echo '<div class="fail">' . implode('<br>', array_map('safe', array_unique($errors))) . '</div>';
    exit;
}
$data['dob'] = $dob->format('d/m/Y');
$id = 'REG-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
?>
<p class="stamp">Registration successful</p>
<p>Application number: <strong><?= $id ?></strong></p>
<table>
<?php foreach ($labels as $key => $label): ?>
  <tr><th><?= $label ?></th><td><?= nl2br(safe($data[$key])) ?></td></tr>
<?php endforeach; ?>
</table>
<button type="button" id="print">Print</button>
<button type="button" id="again" class="plain">New registration</button>
