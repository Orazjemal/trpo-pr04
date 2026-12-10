<?php
declare(strict_types=1);
function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function field(array $input, string $key): string { return is_scalar($input[$key] ?? null) ? trim((string)$input[$key]) : ''; }
function readJson(string $path): array {
    if (!is_file($path)) throw new RuntimeException('Файл данных отсутствует');
    $raw = file_get_contents($path);
    if ($raw === false) throw new RuntimeException('Не удалось прочитать данные');
    $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($data)) throw new RuntimeException('Ожидался массив JSON');
    return $data;
}
function updateJson(string $path, callable $update): mixed {
    $handle = fopen($path, 'c+');
    if (!$handle) throw new RuntimeException('Хранилище недоступно');
    try {
        if (!flock($handle, LOCK_EX)) throw new RuntimeException('Хранилище занято');
        $raw = stream_get_contents($handle);
        $rows = json_decode($raw === '' ? '[]' : $raw, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($rows)) throw new RuntimeException('Некорректное хранилище');
        [$rows, $result] = $update($rows);
        $encoded = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
        rewind($handle);
        if (fwrite($handle, $encoded) !== strlen($encoded)) throw new RuntimeException('Ошибка записи');
        ftruncate($handle, strlen($encoded)); fflush($handle);
        return $result;
    } finally { flock($handle, LOCK_UN); fclose($handle); }
}
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(24)); }
function verifyCsrf(): bool { return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], field($_POST, 'csrf')); }
function redirect(string $url): never { header('Location: '.$url, true, 302); exit; }

function normalizeEmployee(array $row): array {
    return ['id'=>(int)$row['id'], 'name'=>trim($row['name']), 'department'=>trim($row['department']), 'experience'=>(int)$row['experience'], 'email'=>trim($row['email'])];
}
function loadEmployees(string $path): array {
    $file=fopen($path,'r'); if (!$file) throw new RuntimeException('Не удалось открыть CSV');
    try {
        $keys=fgetcsv($file,0,';', '"', ''); $rows=[];
        if (!$keys) throw new RuntimeException('Нет заголовка CSV');
        $keys[0]=ltrim($keys[0], "\xEF\xBB\xBF");
        while (($row=fgetcsv($file,0,';', '"', ''))!==false) {
            if(count($keys)!==count($row)) throw new RuntimeException('Некорректная строка CSV');
            $rows[]=normalizeEmployee(array_combine($keys,$row));
        } return $rows;
    } finally { fclose($file); }
}
function validateInput(array $input): array {
    $errors=[]; $name=field($input,'name'); $email=field($input,'email');
    if ($name==='' || preg_match_all('/./us',$name)>100) $errors['name']='Введите имя длиной до 100 символов';
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors['email']='Введите корректный email';
    if(field($input,'department')==='') $errors['department']='Укажите отдел';
    $years=filter_var(field($input,'experience'),FILTER_VALIDATE_INT);
    if($years===false || $years<0 || $years>60) $errors['experience']='Стаж должен быть целым числом от 0 до 60';
    return $errors;
}
