<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'étudiants</title>
</head>
<body>
<h2>Recherche d'étudiants</h2>

<?php
// utilisation du fichier pour les options de la db et PDO
require_once("ressources_communes_etudiant.php");
// Constants
define("YEAR_MINI", 1900);



// formulaire de recherche multicritère selon les options demandées
function form_options($base) {
echo  "<form method=\"post\">\n";

// champ de saisie
echo  "<p>\n";
echo  "<label>Nom d'étudiant</label>\n";
echo  "<input type=\"text\" name=\"student_name\">\n";
echo  "</p>\n";

// liste déroulante des formations
echo  "<p>\n";
echo  "<label>Formation</label>\n";
formation_list($base);
echo  "</p>\n";

// liste déroulante des pays
echo  "<p>\n";
echo  "<label>Pays</label>\n";
country_list($base);
echo  "</p>\n";

// liste déroulante de l'année de naissance minimale
echo  "<p>\n";
echo  "<label>Naissance entre l'année </label>\n";
$current_year = current_year();
student_birth_year ('year_begin', YEAR_MINI, $current_year);
echo  "<p>\n";

// liste déroulante de l'année de naissance maximale
echo  "<p>\n";
echo  "<label>et l'année </label>\n";
$current_year = current_year();
student_birth_year ('year_begin', YEAR_MINI, $current_year);
echo  "</p>\n";

// boutton de recherche pour valider le formulaire
echo  "<p>\n";
echo  "<input type=\"submit\" name=\"recherche\" value=\"Rechercher\">\n";
// function liste des pays de la base
echo  "</p>\n";

echo  "</form>\n";
}




// liste des formations via une boucle foreach
function formation_list($base) {
// début de l'élement du formulaire
echo  "<select name=\"formation\">\n";
echo  "<option value=\"\">Indifférent</option>\n";
// sélection de id et name de tous les formations
$request="SELECT id, name FROM course ORDER BY name;";
try {
    $responses= $base->query($request);
} catch (PDOException $e) {
    exit("erreur lors de la recherche : ". $e->getMessage());
}

// options suivantes disponibles  
foreach($responses as $response){
$id= htmlspecialchars($response['id'], HTMLSPECIALCHARS_FLAGS, HTMLSPECIALCHARS_ENCODING);
$name= htmlspecialchars($response['name'], HTMLSPECIALCHARS_FLAGS, HTMLSPECIALCHARS_ENCODING);
echo  "option value=\"$id\">$name</option>\n";
}

// destruction du jeu de responses de la request
unset($responses);

// fin de l'élement du formulaire
echo "</select>\n";
}




function country_list($base) {
// liste des formations via une boucle foreach
// début de l'élement du formulaire
echo  "<select name=\"country\">\n";
echo  "<option value=\"\">Indifférent</option>\n";

// sélection de id et name de tous les formations
$request="SELECT id, name FROM country ORDER BY name;";
try {
    $responses= $base->query($request);
} catch (PDOException $e) {
    exit("erreur lors de la recherche ". $e->getMessage());
}

// options suivantes disponibles  
foreach($responses as $response){
$id= htmlspecialchars($response['id'], HTMLSPECIALCHARS_FLAGS, HTMLSPECIALCHARS_ENCODING);
$name= htmlspecialchars($response['name'], HTMLSPECIALCHARS_FLAGS, HTMLSPECIALCHARS_ENCODING);
echo  "option value=\"$id\">$name</option>\n";
}

// destruction du jeu de responses de la request
unset($responses);

// fin de l'élement du formulaire
echo "</select>\n";
}






// renvoi l'année courante grâce à la fonction prédefini
function current_year(){
$current_date = getdate();
return $current_date['year'];
}

// liste déroulante d'années de naissance comprises entre deux bornes et classées par ordre décroissant
function student_birth_year($list_name, $year_min, $year_max) {

    $list_name = htmlspecialchars($list_name, HTMLSPECIALCHARS_FLAGS, HTMLSPECIALCHARS_ENCODING);
echo  "<select name=\"$list_name\">\n";
echo  "<option value=\"\">Indifférent</option>\n";

for($year = $year_max; $year >= $year_min; $year--) {
echo  "<option value=\"$year\">$year</option>\n";
}

echo  "<option value=\"\">Indifférent</option>\n";
for($year_next = $year -1; $year_next < $year; $year--) {
echo  "<option value=\"$year_next\">$year_next</option>\n";
}

echo  "</select>\n";
}



// recherche étudiants dans la db en utilisant les données saisi du formulaire
function search_students_in_db($base)
{
    // construction de la requête
    $request = "SELECT name, student.id AS 'id'"
            ."FROM student, country, course"
            ."WHERE student.country_id = country.country_id"
            ."AND student.course_id = course.course_id";

// restriction de recherche selon mot saisi
    if (!empty($_POST['student_name'])) {
        $student_name = $base->quote('%' . trim($_POST['student_name'] . '%'));
        $request .= "AND name LIKE $student_name ";
    }

// restriction de recherche selon la formation
    if (!empty($_POST['formation'])) {
        $formation = $base->quote(htmlspecialchars_decode($_POST['formation']));
        $request .= "AND course.course_id = $formation";
    }

// restriction de recherche selon le pays
    if (!empty($_POST['country'])) {
        $country = $base->quote(htmlspecialchars_decode($_POST['country']));
        $request .= "AND course.course_id = $country";
    }

// restriction de recherche selon l'année
    if (!empty($_POST['year_begin'])) {
        $year_begin = $base->quote($_POST['year_begin']);
        $request .= "AND YEAR(birthday) >= $year_begin";
    }
// classement des résultats par ordre alphabetique
    $request .= "ORDER BY name;";
// exécution de la requête
    try {
        $responses = $base->query($request);
    } catch (PDOException $e) {
        exit("erreur lors de la recherche " . $e->getMessage());
}

    return $responses;
}





// Affichage des étudiants trouvés dont avec lien hypertextes
function display_students($students) {
    echo "<h2>Résultat</h2>\n";
    //  au moins un étudiant à afficher
    if ($students && $students-> rowcount() > 0) {
    foreach ($students as $student)
        echo "<p><a href=\"fiche_etudiants.php?id=".$student['id']."\">"
        .htmlspecialchars($student['name'], HTMLSPECIALCHARS_FLAGS, HTMLSPECIALCHARS_ENCODING)
        ."</a></p>\n"; 
}
}
 // Programme main

$base = PDO_connect_MySQL();
form_options($base);
// Si une recherche avec bouton "Rechercher" cliqué
if(isset($_POST['recherche'])) {
    $students = search_students_in_db($base);
    display_students($students);
    // destruction de l'objet apres la requête
unset($students);
}
// ferrmeture de la connexion au serveur MySQL
unset($base)

?>

</body>
</html>