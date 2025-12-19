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

// Query: average note per film
$sql = "SELECT f.titre, AVG(e.Note) AS moyenne
        FROM films f
        LEFT JOIN evaluations e ON f.numFilm = e.numFilm
        GROUP BY f.numFilm
        ORDER BY moyenne DESC";

$result = $conn->query($sql);

echo "<h1>Résultats des films</h1>";
echo "<table border='1' cellpadding='10'>
        <tr><th>Titre Film</th><th>Moyenne</th></tr>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $moyenne = $row['moyenne'] !== null ? number_format($row['moyenne'], 2) : "0.00";
        echo "<tr>
                <td>{$row['titre']}</td>
                <td>{$moyenne}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='2'>Aucune évaluation</td></tr>";
}

echo "</table>";

$conn->close();
?>
