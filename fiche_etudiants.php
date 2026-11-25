<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fiche étudiant</title>
</head>
<body>

<?php
// utilisation du fichier pour les options de la db et PDO
require_once("ressources_communes_etudiant.php");

// recherche étudiants dans la db avec son identifiant et modules options choisi
function search_students($base, $id) {
$id = $base->quote("$id");
$request = "SELECT name, firstname, birthday, country_id, course_id
            FROM student, country, course
            WHERE student.student_id = $id
            AND student.country_id = country.country_id
            AND student.course_id = course.course_id;"; 

try {
    $responses= $base->query($request);
} catch (PDOException $e) {
    exit("erreur lors de la recherche " . $e->getMessage());
}
return $responses;

}

// Affichage de la fiche d'un étudiant
function display_student($student) {
    $date_birthday = new DateTime($student['birthday']);
    $date_birthday_format = $date_birthday->format('Y-m-d');
    echo "<h2>Fiche étudiant</h2>\n";
    echo "<p><strong>Nom : </strong>"
    .htmlspecialchars($student['name'], HTMLSPECIALCHARS_FLAGS, HTMLSPECIALCHARS_ENCODING)."</p>\n";
    echo "<p><strong>Prénom : </strong>"
    .htmlspecialchars(strtoupper('firstname'), HTMLSPECIALCHARS_FLAGS, HTMLSPECIALCHARS_ENCODING)."</p>\n";
    echo "<p><strong>Date de naissance : </strong>"
    .htmlspecialchars($date_birthday_format, HTMLSPECIALCHARS_FLAGS, HTMLSPECIALCHARS_ENCODING)."</p>\n";
    echo "<p><strong>Pays : </strong>"
    .htmlspecialchars($student['country_id'], HTMLSPECIALCHARS_FLAGS, HTMLSPECIALCHARS_ENCODING)."</p>\n";
    echo "<p><strong>Formation : </strong>"
    .htmlspecialchars($student['course_id'], HTMLSPECIALCHARS_FLAGS, HTMLSPECIALCHARS_ENCODING)."</p>\n";
}

// programme main
// si la page est appelée avec un identifiant (paramètre passé par URL)
if (!empty($_GET['id'])) {

    // Lecture dans la base de données
$base = PDO_connecte_MySQL();
   $students = search_students($base, $_GET['id']);
   unset($base);

   // au cas où résultat trouvé
if ($students && $students->rowCount() > 0) {
    display_student($students->fetch(PDO::FETCH_ASSOC));
    unset($students);
}
// au cas où aucun résultat trouvé
else 
    echo "<p>Aucun étudiant ne correspond à cet identifiant.</p>\n";
}

// lien pour une nouvelle recherche renvoyant à une nouvelle recherche
echo "<p>Faire une <a href=\"recherche_etudiants.php\">nouvelle recherche</a></p>\n";

?>
</body>
</html>