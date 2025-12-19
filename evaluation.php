<?php
// Connect to database
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "bd<numéro>";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$email = $_POST['em'] ?? '';
$mdp = $_POST['mdp'] ?? '';
$film_id = $_POST['sl'] ?? '';
$note_scenario = floatval($_POST['nsc'] ?? 0);
$note_image = floatval($_POST['nim'] ?? 0);
$note_son = floatval($_POST['nson'] ?? 0);
$has_message = isset($_POST['mess']) ? 1 : 0;

// Validate required fields
if (empty($email) || empty($mdp) || empty($film_id)) {
    die("<p style='color:red'>Please fill in all required fields!</p>");
}

// 1. Check member authentication
$sql = "SELECT * FROM membres WHERE email=? AND MotPasse=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $mdp);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<p style='color:red'>Authentification erronée</p>";
    exit;
}

// 2. Calculate note
$note = $note_scenario + $note_image + $note_son;
if ($has_message) {
    $note *= 2;
}

// Current date
$dateEva = date('Y-m-d');

// 3. Check if evaluation exists
$sql = "SELECT * FROM evaluations WHERE email=? AND numFilm=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $email, $film_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Update existing evaluation
    $sql = "UPDATE evaluations SET Note=?, DateEva=? WHERE email=? AND numFilm=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("dssi", $note, $dateEva, $email, $film_id);
    $stmt->execute();
    echo "<p style='color:green'>Mise à jour effectuée avec succès</p>";
} else {
    // Insert new evaluation
    $sql = "INSERT INTO evaluations (numFilm, email, Note, DateEva) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isds", $film_id, $email, $note, $dateEva);
    $stmt->execute();
    echo "<p style='color:green'>Evaluation ajoutée avec succès</p>";
}

$stmt->close();
$conn->close();
?>
