<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Анкета</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .logged-in {
            background: #e6fffa;
            color: #234e52;
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 15px;
            border-left: 4px solid #38a169;
        }
        .logged-in a {
            color: #e67e22;
            font-weight: 600;
        }
        .credentials {
            background: #fefcbf;
            border: 2px solid #e67e22;
            padding: 15px;
            margin: 15px 0;
            border-radius: 10px;
            font-size: 1.1em;
            text-align: center;
        }
        .bottom-links {
            margin-top: 25px;
            text-align: center;
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        .bottom-links a {
            display: inline-block;
            background: #e67e22;
            color: white;
            text-decoration: none;
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.2s;
        }
        .bottom-links a:hover {
            background: #d35400;
            transform: translateY(-2px);
        }
        .auth-hint {
            text-align: center;
            color: #718096;
            font-size: 0.85rem;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Анкета</h1>

        <?php if ($is_logged_in): ?>
            <p class="logged-in">
                ✅ Вы авторизованы (ID: <?= htmlspecialchars($user_id) ?>)
                <a href="index.php?logout=1">🚪 Выйти</a>
            </p>
        <?php endif; ?>

        <?php if (!empty($messages)): ?>
            <div class="messages">
                <?php foreach ($messages as $msg): ?>
                    <?= $msg ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="index.php">
            <div class="form-group">
                <label for="full_name">ФИО:</label>
                <input type="text" id="full_name" name="full_name"
                    value="<?= htmlspecialchars($values['full_name'] ?? '') ?>"
                    <?= !empty($errors['full_name']) ? 'class="error"' : '' ?>>
                <?php if (!empty($errors['full_name'])): ?>
                    <span class="field-error">Некорректное ФИО</span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="phone">Телефон:</label>
                <input type="tel" id="phone" name="phone"
                    value="<?= htmlspecialchars($values['phone'] ?? '') ?>"
                    <?= !empty($errors['phone']) ? 'class="error"' : '' ?>>
                <?php if (!empty($errors['phone'])): ?>
                    <span class="field-error">Некорректный телефон</span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email"
                    value="<?= htmlspecialchars($values['email'] ?? '') ?>"
                    <?= !empty($errors['email']) ? 'class="error"' : '' ?>>
                <?php if (!empty($errors['email'])): ?>
                    <span class="field-error">Некорректный email</span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="birth_date">Дата рождения:</label>
                <input type="date" id="birth_date" name="birth_date"
                    value="<?= htmlspecialchars($values['birth_date'] ?? '') ?>"
                    <?= !empty($errors['birth_date']) ? 'class="error"' : '' ?>>
                <?php if (!empty($errors['birth_date'])): ?>
                    <span class="field-error">Некорректная дата</span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Пол:</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="gender" value="male"
                            <?= ($values['gender'] ?? '') === 'male' ? 'checked' : '' ?>
                            <?= !empty($errors['gender']) ? 'class="error"' : '' ?>> Мужской
                    </label>
                    <label>
                        <input type="radio" name="gender" value="female"
                            <?= ($values['gender'] ?? '') === 'female' ? 'checked' : '' ?>
                            <?= !empty($errors['gender']) ? 'class="error"' : '' ?>> Женский
                    </label>
                </div>
                <?php if (!empty($errors['gender'])): ?>
                    <span class="field-error">Выберите пол</span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="languages">Любимые языки программирования:</label>
                <select id="languages" name="languages[]" multiple size="6"
                    <?= !empty($errors['languages']) ? 'class="error"' : '' ?>>
                    <?php foreach ($languages_from_db as $lang): ?>
                        <option value="<?= htmlspecialchars($lang) ?>" 
                            <?= in_array($lang, $values['languages'] ?? []) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($lang) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['languages'])): ?>
                    <span class="field-error">Выберите хотя бы один язык</span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="biography">Биография:</label>
                <textarea id="biography" name="biography" rows="6"
                    <?= !empty($errors['biography']) ? 'class="error"' : '' ?>><?= htmlspecialchars($values['biography'] ?? '') ?></textarea>
                <?php if (!empty($errors['biography'])): ?>
                    <span class="field-error">Биография слишком длинная</span>
                <?php endif; ?>
            </div>

            <div class="form-group checkbox">
                <label>
                    <input type="checkbox" name="contract_accepted" value="1"
                        <?= !empty($values['contract_accepted']) ? 'checked' : '' ?>
                        <?= !empty($errors['contract_accepted']) ? 'class="error"' : '' ?>>
                    Я ознакомлен(а) с контрактом
                </label>
                <?php if (!empty($errors['contract_accepted'])): ?>
                    <span class="field-error">Необходимо подтвердить согласие</span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <button type="submit">
                    <?= $is_logged_in ? '💾 Сохранить изменения' : '📤 Отправить' ?>
                </button>
            </div>
        </form>

        <div class="bottom-links">
            <a href="login.php">🔑 Войти</a>
            <a href="view.php">📊 Все анкеты</a>
        </div>

        <?php if (!$is_logged_in): ?>
            <div class="auth-hint">
                <small>✏️ Для редактирования данных нужна авторизация</small>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>