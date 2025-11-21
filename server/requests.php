<?php
session_start();
include("../common/db.php");


// -------------------------
// SIGNUP
// -------------------------
if (isset($_POST['signup'])) {

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $address  = $_POST['address'];

    // Password hashing (good practice)
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $hashed, $address);

    if ($stmt->execute()) {
        $_SESSION["user"] = [
            "username" => $username,
            "email" => $email,
            "user_id" => $conn->insert_id
        ];
        header("location: /discuss");
        exit;
    } else {
        echo "User registration failed!";
    }
}



// -------------------------
// LOGIN
// -------------------------
else if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $row['password'])) {

            $_SESSION["user"] = [
                "username" => $row['username'],
                "email" => $email,
                "user_id" => $row['id']
            ];

            header("location: /discuss");
            exit;
        }
    }

    echo "Invalid email or password!";
}



// -------------------------
// LOGOUT
// -------------------------
else if (isset($_GET['logout'])) {

    session_unset();
    session_destroy();
    header("location: /discuss");
    exit;
}




// -------------------------
// ASK QUESTION
// -------------------------
else if (isset($_POST["ask"])) {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $category_id = $_POST['category'];
    $user_id = $_SESSION['user']['user_id'];

    $stmt = $conn->prepare("INSERT INTO questions (title, description, category_id, user_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $title, $description, $category_id, $user_id);

    if ($stmt->execute()) {
        header("location: /discuss");
        exit;
    } else {
        echo "Question could not be added!";
    }
}



// -------------------------
// ADD ANSWER
// -------------------------
else if (isset($_POST["answer"])) {

    $answer = $_POST['answer'];
    $question_id = $_POST['question_id'];
    $user_id = $_SESSION['user']['user_id'];

    $stmt = $conn->prepare("INSERT INTO answers (answer, question_id, user_id) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $answer, $question_id, $user_id);

    if ($stmt->execute()) {
        header("location: /discuss?q-id=$question_id");
        exit;
    } else {
        echo "Answer not submitted!";
    }
}



// -------------------------
// DELETE QUESTION
// -------------------------
else if (isset($_GET["delete"])) {

    $qid = $_GET["delete"];

    $stmt = $conn->prepare("DELETE FROM questions WHERE id = ?");
    $stmt->bind_param("i", $qid);

    if ($stmt->execute()) {
        header("location: /discuss");
        exit;
    } else {
        echo "Question not deleted!";
    }
}

?>
