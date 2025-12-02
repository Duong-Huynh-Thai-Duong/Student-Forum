<?php
function getQuestion($pdo, $id) {
    $parameter = ['id' => $id];
    $query = query($pdo, 'SELECT * FROM question WHERE id = :id', $parameter);
    return $query->fetch();
}

function allUsers($pdo) {
    $query = query($pdo, 'SELECT * FROM user');
    return $query->fetchAll();
}

function allQuestions($pdo) {
    $sql = 'SELECT question.id, question.userid, text, date, img, `name`, email, moduleName FROM question
            INNER JOIN user ON userid = user.id
            INNER JOIN module ON moduleid = module.id';
    $query = query($pdo, $sql);
    return $query->fetchAll();
}

function allModules($pdo) {
    $query = query($pdo, 'SELECT * FROM module');
    return $query->fetchAll();
}

function insertQuestion($pdo, $text, $userid, $moduleid, $img = null) {
    $query = 'INSERT INTO question (text, date, userid, moduleid, img)
              VALUES (:text, CURDATE(), :userid, :moduleid, :img)';
    $parameters = ['text' => $text, 'userid' => $userid, 'moduleid' => $moduleid, 'img' => $img];
    query($pdo, $query, $parameters);
}

function deleteQuestion($pdo, $questionId) {
    $stmt = query($pdo, 'SELECT img FROM question WHERE id = :id', ['id' => $questionId]);
    $row = $stmt->fetch();
    if ($row && !empty($row['img'])) {
        $imgPath = __DIR__ . '/../img/' . $row['img'];
        if (is_file($imgPath)) {
            @unlink($imgPath);
        }
    }
    $query = 'DELETE FROM question WHERE id = :id';
    $parameters = ['id' => $questionId];
    query($pdo, $query, $parameters);
}
function updateQuestion($pdo, $questionId, $text) {
    $query = 'UPDATE question SET text = :text WHERE id = :id';
    $parameters = ['text' => $text, 'id' => $questionId];
    query($pdo, $query, $parameters);
}

function query($pdo, $sql, $parameters = []) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($parameters);
    return $stmt;
}

function totalQuestions($pdo) {
    $query = query($pdo, 'SELECT COUNT(*) FROM question');
    $row = $query->fetch();
    return $row[0];
}

function getModule($pdo, $id) {
    $parameters = ['id' => $id];
    $query = query($pdo, 'SELECT * FROM module WHERE id = :id', $parameters);
    return $query->fetch();
}

function insertModule($pdo, $moduleName) {
    $query = 'INSERT INTO module (moduleName) VALUES (:moduleName)';
    $parameters = ['moduleName' => $moduleName];
    query($pdo, $query, $parameters);
}

function updateModule($pdo, $id, $moduleName) {
    $query = 'UPDATE module SET moduleName = :moduleName WHERE id = :id';
    $parameters = ['id' => $id, 'moduleName' => $moduleName];
    query($pdo, $query, $parameters);
}

function deleteModule($pdo, $id) {
    $query = 'DELETE FROM module WHERE id = :id';
    $parameters = ['id' => $id];
    query($pdo, $query, $parameters);
}

function getUser($pdo, $id) {
    $parameters = ['id' => $id];
    $query = query($pdo, 'SELECT * FROM user WHERE id = :id', $parameters);
    return $query->fetch();
}

function insertUser($pdo, $name, $email, $password, $roleid) {
    $query = 'INSERT INTO user (name, email, password, roleid) 
              VALUES (:name, :email, :password, :roleid)';
    $parameters = [
        'name' => $name,
        'email' => $email,
        'password' => $password,
        'roleid' => $roleid
    ];
    query($pdo, $query, $parameters);
}

function updateUser($pdo, $id, $name, $email, $roleid) {
    $query = 'UPDATE user SET name = :name, email = :email, roleid = :roleid WHERE id = :id';
    $parameters = [
        'id' => $id,
        'name' => $name,
        'email' => $email,
        'roleid' => $roleid
    ];
    query($pdo, $query, $parameters);
}

function deleteUser($pdo, $id) {
    $parameters = ['id' => $id];
    query($pdo, 'DELETE FROM user WHERE id = :id', $parameters);
}

function allRoles($pdo) {
    $query = query($pdo, 'SELECT * FROM role');
    return $query->fetchAll();
}

function insertMessage($pdo, $userid, $subject, $text) {
    $query = 'INSERT INTO message (userid, subject, text) VALUES (:userid, :subject, :text)';
    $parameters = [
        'userid' => $userid, 
        'subject' => $subject, 
        'text' => $text
    ];
    query($pdo, $query, $parameters);
}

function allMessages($pdo) {
    $sql = 'SELECT message.id, subject, text, `name`, `email` 
            FROM message
            INNER JOIN user ON userid = user.id';
    $query = query($pdo, $sql);
    return $query->fetchAll();
}

function deleteMessage($pdo, $id) {
    $parameters = ['id' => $id];
    query($pdo, 'DELETE FROM message WHERE id = :id', $parameters);
}

function findUserByEmail($pdo, $email) {
    $parameters = ['email' => $email];
    $query = query($pdo, 'SELECT * FROM user WHERE email = :email', $parameters);
    return $query->fetch();
}