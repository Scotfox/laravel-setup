<?php
//Підключаємо класи до session_start(), щоб PHP міг коректно зберігати об'єкти в сесії
require_once 'BankAccount.php';
require_once 'SavingsAccount.php';

session_start();

//Скидання даних сесії (кнопка "Скинути рахунки")
if (isset($_POST['action']) && $_POST['action'] === 'reset') 
{
    session_unset();
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

//Ініціалізація рахунків при першому запуску
if (!isset($_SESSION['bank_account']) || !isset($_SESSION['savings_account'])) 
{
    $_SESSION['bank_account'] = new BankAccount(1000, 'USD');
    $_SESSION['savings_account'] = new SavingsAccount(5000, 'UAH');
    $_SESSION['interest_rate'] = 5.0;
    $_SESSION['history'] = [
        "Систему ініціалізовано. Створено базовий рахунок (1000 USD) та накопичувальний рахунок (5000 UAH)."
    ];
}

// Відновлюємо статичну властивість зі збереженої сесії
SavingsAccount::$interestRate = $_SESSION['interest_rate'];

/** @var BankAccount $bankAccount */
$bankAccount = $_SESSION['bank_account'];
/** @var SavingsAccount $savingsAccount */
$savingsAccount = $_SESSION['savings_account'];

$message = '';
$error = '';

//Обробка POST-запитів із форм
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) 
{
    $action = $_POST['action'];
    $accountType = $_POST['account_type'] ?? '';
    $amount = isset($_POST['amount']) && $_POST['amount'] !== '' ? (float)$_POST['amount'] : 0;

    //Визначаємо, з яким саме об'єктом працюємо 
    $targetAccount = ($accountType === 'savings') ? $savingsAccount : $bankAccount;
    $accountName = ($accountType === 'savings') ? 'Накопичувальний рахунок' : 'Основний рахунок';

    try {
        if ($action === 'deposit') 
        {
            $targetAccount->deposit($amount);
            $message = "{$accountName} успішно поповнено на {$amount} {$targetAccount->getCurrency()}.";
            $_SESSION['history'][] = "[УСПІХ] {$message}";
        } elseif ($action === 'withdraw') 
        {
            $targetAccount->withdraw($amount);
            $message = "З рахунку «{$accountName}» знято {$amount} {$targetAccount->getCurrency()}.";
            $_SESSION['history'][] = "[УСПІХ] {$message}";
        } elseif ($action === 'apply_interest') 
        {
            $oldBalance = $savingsAccount->getBalance();
            $savingsAccount->applyInterest();
            $diff = round($savingsAccount->getBalance() - $oldBalance, 2);
            $message = "Нараховано відсотки (" . SavingsAccount::$interestRate . "%): +{$diff} {$savingsAccount->getCurrency()}.";
            $_SESSION['history'][] = "[УСПІХ] {$message}";
        } elseif ($action === 'change_rate') 
        {
            $newRate = isset($_POST['new_rate']) ? (float)$_POST['new_rate'] : 0;
            if ($newRate < 0) 
            {
                throw new Exception("Відсоткова ставка не може бути меншою за 0%!");
            }
            SavingsAccount::$interestRate = $newRate;
            $_SESSION['interest_rate'] = $newRate;
            $message = "Статичну відсоткову ставку змінено на {$newRate}%.";
            $_SESSION['history'][] = "[ІНФО] {$message}";
        } elseif ($action === 'create_custom') 
        {
            //Додаткова перевірка створення рахунку з довільним балансом (для тесту MIN_BALANCE)
            $initBalance = (float)($_POST['init_balance'] ?? 0);
            $currency = htmlspecialchars(trim($_POST['currency'] ?? 'USD'));
            $_SESSION['bank_account'] = new BankAccount($initBalance, $currency);
            $bankAccount = $_SESSION['bank_account'];
            $message = "Перестворено основний рахунок з балансом {$initBalance} {$currency}.";
            $_SESSION['history'][] = "[ІНФО] {$message}";
        }
    } catch (Exception $e) 
    {
        //Перехоплення винятків 
        $error = $e->getMessage();
        $_SESSION['history'][] = "[ПОМИЛКА / EXCEPTION] {$accountName}: {$error}";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №5 — ООП в PHP</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 960px; margin: 0 auto; }
        h1 { text-align: center; color: #2c3e50; margin-bottom: 20px; }
        .alert { padding: 14px 18px; border-radius: 6px; margin-bottom: 20px; font-weight: 500; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .cards { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }
        .card { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .card h2 { margin-top: 0; color: #34495e; font-size: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .balance { font-size: 28px; font-weight: bold; color: #27ae60; margin: 15px 0; }
        .meta { font-size: 14px; color: #666; margin-bottom: 15px; }
        .form-group { margin-bottom: 12px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 14px; font-weight: 600; }
        input[type="number"], input[type="text"], select {
            width: 100%; padding: 9px 12px; border: 1px solid #ccc; border-radius: 5px; font-size: 15px;
        }
        .btn-group { display: flex; gap: 10px; margin-top: 10px; flex-wrap: wrap; }
        button {
            padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer;
            font-weight: 600; font-size: 14px; transition: opacity 0.2s;
        }
        button:hover { opacity: 0.9; }
        .btn-deposit { background-color: #2ecc71; color: white; flex: 1; }
        .btn-withdraw { background-color: #e74c3c; color: white; flex: 1; }
        .btn-interest { background-color: #3498db; color: white; width: 100%; margin-top: 8px; }
        .btn-secondary { background-color: #7f8c8d; color: white; }
        .history { background: #1e272e; color: #d2dae2; padding: 15px 20px; border-radius: 8px; }
        .history h3 { margin-top: 0; color: #fff; font-size: 16px; }
        .history ul { list-style: none; padding: 0; margin: 0; max-height: 220px; overflow-y: auto; font-family: monospace; font-size: 13px; }
        .history li { padding: 5px 0; border-bottom: 1px solid #2f3640; }
        .top-bar { display: flex; justify-content: flex-end; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Банківська система (ЛР №5 — ООП)</h1>

    <div class="top-bar">
        <form method="POST">
            <input type="hidden" name="action" value="reset">
            <button type="submit" class="btn-secondary">Скинути всі рахунки до початкових</button>
        </form>
    </div>

    <!--Виведення повідомлень або перехоплених винятків-->
    <?php if ($message !== ''): ?>
        <div class="alert alert-success">✅ <?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error">❌ <strong>Виняток (Exception):</strong> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="cards">
        <!--Картка 1: BankAccount-->
        <div class="card">
            <h2>Основний рахунок (BankAccount)</h2>
            <div class="balance">
                <?= number_format($bankAccount->getBalance(), 2, '.', ' ') ?> <?= htmlspecialchars($bankAccount->getCurrency()) ?>
            </div>
            <div class="meta">
                Мінімальний баланс (константа <code>MIN_BALANCE</code>): <strong><?= BankAccount::MIN_BALANCE ?></strong>
            </div>

            <form method="POST">
                <input type="hidden" name="account_type" value="bank">
                <div class="form-group">
                    <label for="bank_amount">Сума операції (<?= htmlspecialchars($bankAccount->getCurrency()) ?>):</label>
                    <!--step="any" та без min="0", щоб можна було спеціально ввести мінус і протестувати Exception-->
                    <input type="number" step="any" id="bank_amount" name="amount" placeholder="Наприклад: 250" required>
                </div>
                <div class="btn-group">
                    <button type="submit" name="action" value="deposit" class="btn-deposit">Поповнити (deposit)</button>
                    <button type="submit" name="action" value="withdraw" class="btn-withdraw">Зняти (withdraw)</button>
                </div>
            </form>

            <hr style="margin: 20px 0; border: none; border-top: 1px solid #eee;">

            <!--Форма для тестування створення рахунку з помилковим початковим балансом-->
            <form method="POST">
                <input type="hidden" name="action" value="create_custom">
                <div class="form-group">
                    <label>Перестворити рахунок (тест конструктора):</label>
                    <div style="display: flex; gap: 8px;">
                        <input type="number" step="any" name="init_balance" placeholder="Початковий баланс" required>
                        <select name="currency" style="width: 110px;">
                            <option value="USD">USD</option>
                            <option value="EUR">EUR</option>
                            <option value="UAH">UAH</option>
                        </select>
                        <button type="submit" class="btn-secondary">Створити</button>
                    </div>
                </div>
            </form>
        </div>

        <!--Картка 2: SavingsAccount-->
        <div class="card">
            <h2>Накопичувальний (SavingsAccount)</h2>
            <div class="balance">
                <?= number_format($savingsAccount->getBalance(), 2, '.', ' ') ?> <?= htmlspecialchars($savingsAccount->getCurrency()) ?>
            </div>
            <div class="meta">
                Статична ставка (<code>SavingsAccount::$interestRate</code>): <strong><?= SavingsAccount::$interestRate ?>%</strong>
            </div>

            <form method="POST">
                <input type="hidden" name="account_type" value="savings">
                <div class="form-group">
                    <label for="savings_amount">Сума операції (<?= htmlspecialchars($savingsAccount->getCurrency()) ?>):</label>
                    <input type="number" step="any" id="savings_amount" name="amount" placeholder="Наприклад: 1000 або 99999" required>
                </div>
                <div class="btn-group">
                    <button type="submit" name="action" value="deposit" class="btn-deposit">Поповнити (deposit)</button>
                    <button type="submit" name="action" value="withdraw" class="btn-withdraw">Зняти (withdraw)</button>
                </div>
            </form>

            <!--Кнопка нарахування відсотків applyInterest()-->
            <form method="POST">
                <input type="hidden" name="account_type" value="savings">
                <input type="hidden" name="action" value="apply_interest">
                <button type="submit" class="btn-interest">
                    Нарахувати відсотки (+<?= SavingsAccount::$interestRate ?>%) — applyInterest()
                </button>
            </form>

            <hr style="margin: 20px 0; border: none; border-top: 1px solid #eee;">

            <!--Зміна статичної властивості $interestRate-->
            <form method="POST">
                <input type="hidden" name="action" value="change_rate">
                <div class="form-group">
                    <label>Змінити статичну ставку (%):</label>
                    <div style="display: flex; gap: 8px;">
                        <input type="number" step="any" name="new_rate" value="<?= SavingsAccount::$interestRate ?>" required>
                        <button type="submit" class="btn-secondary">Оновити ставку</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!--Журнал операцій у поточній сесії-->
    <div class="history">
        <h3>Історія операцій та перехоплених винятків (Сесія):</h3>
        <ul>
            <?php foreach (array_reverse($_SESSION['history']) as $logItem): ?>
                <li><?= htmlspecialchars($logItem) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

</body>
</html>