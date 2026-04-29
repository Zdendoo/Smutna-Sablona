<?php
require_once('config.php'); 
require_once('classes/database.php');
require_once('classes/qna.php');

use Classes\QnA;

$qna_logic = new QnA();
$otazky_odpovede = $qna_logic->getQuestions();
?>

<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moja stránka</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/accordion.css">
    <link rel="stylesheet" href="css/banner.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
  
<?php include 'parts/header.php'; ?>

  <main>
    <section class="banner">
      <div class="container text-white">
        <h1>Q&A</h1>
      </div>
    </section>
    
    <section class="container">
      <div class="row">
        <div class="col-100 text-center">
          <p><strong><em>Tu sú odpovede na vaše otázky.</em></strong></p>
        </div>
      </div>
    </section>

    <section class="container">
      <?php 
      if(!empty($otazky_odpovede)) {
          foreach($otazky_odpovede as $polozka) { 
              ?>
              <div class="accordion">
                <div class="question"><?php echo $polozka['otazka']; ?></div>
                <div class="answer"><?php echo $polozka['odpoved']; ?></div>
              </div>
              <?php
          }
      } else {
          echo "<p>Žiadne otázky neboli nájdené.</p>";
      }
      ?>
    </section>
  </main>
  
<?php include 'parts/footer.php'; ?>

<script src="js/accordion.js"></script>
<script src="js/menu.js"></script>
</body>
</html>