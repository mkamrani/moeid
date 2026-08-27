<?php

declare(strict_types=1);

function lightlab_pdo(bool $withDatabase): PDO
{
    $attempts = [
        [DB_HOST, DB_USER, DB_PASS],
        ['127.0.0.1', 'root', ''],
        ['127.0.0.1', 'root', 'root'],
    ];
    $lastError = null;

    foreach ($attempts as [$host, $user, $password]) {
        try {
            $dsn = 'mysql:host=' . $host . ';charset=' . DB_CHARSET;
            if ($withDatabase) {
                $dsn .= ';dbname=' . DB_NAME;
            }

            $pdo = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);

            lightlab_save_credentials($host, $user, $password);
            return $pdo;
        } catch (PDOException $error) {
            $lastError = $error;
        }
    }

    throw new RuntimeException(
        'Could not connect to MySQL. ' . ($lastError?->getMessage() ?? '')
    );
}

function lightlab_save_credentials(string $host, string $user, string $password): void
{
    $config = "<?php\n\n"
        . "define('DB_HOST', " . var_export($host, true) . ");\n"
        . "define('DB_NAME', 'lightlab');\n"
        . "define('DB_USER', " . var_export($user, true) . ");\n"
        . "define('DB_PASS', " . var_export($password, true) . ");\n"
        . "define('DB_CHARSET', 'utf8mb4');\n";

    file_put_contents(__DIR__ . '/config.local.php', $config);
}

function lightlab_split_sql(string $sql): array
{
    $statements = [];
    $current = '';
    $inString = false;

    for ($index = 0, $length = strlen($sql); $index < $length; $index++) {
        $character = $sql[$index];

        if ($character === "'") {
            $inString = !$inString;
        }

        if ($character === ';' && !$inString) {
            if (trim($current) !== '') {
                $statements[] = trim($current);
            }
            $current = '';
            continue;
        }

        $current .= $character;
    }

    if (trim($current) !== '') {
        $statements[] = trim($current);
    }

    return $statements;
}

function lightlab_install(): string
{
    $sql = file_get_contents(dirname(__DIR__) . '/sql/schema.sql');
    if ($sql === false) {
        throw new RuntimeException('Could not read sql/schema.sql.');
    }

    $pdo = lightlab_pdo(false);
    foreach (lightlab_split_sql($sql) as $statement) {
        $pdo->exec($statement);
    }

    $database = lightlab_pdo(true);
    $triggerColumn = $database
        ->query("SHOW COLUMNS FROM experiments LIKE 'trigger_level'")
        ->fetch();
    if (!$triggerColumn) {
        $database->exec(
            'ALTER TABLE experiments
             ADD COLUMN trigger_level TINYINT UNSIGNED NOT NULL DEFAULT 30
             AFTER light_level'
        );
    }

    file_put_contents(__DIR__ . '/installed.lock', date(DATE_ATOM));
    return 'LightLab database is ready.';
}

function lightlab_installed(): bool
{
    return is_file(__DIR__ . '/installed.lock');
}
