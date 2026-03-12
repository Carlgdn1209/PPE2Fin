<?php include_once '_debut.inc.php'; 



?>

<?php $nombreTotalDeReservation=obtenirLeNombreTotalDeReservation();
      $nombreTotalDeReservationValidee= obtenirLeNombreTotalDeReservationValidee();  
      $nombreTotalDeReservationEnCours= obtenirLeNombreTotalDeReservationEnCours();?>


<div>
    <br>
    Nombre de Reservation total : <?php echo $nombreTotalDeReservation["C"]?>
    </br>
    <br>
    Nombre de Reservation Validée: <?php echo $nombreTotalDeReservationValidee["C"]?>
    </br>
    <br>
    Nombre de Reservation en cours : <?php echo $nombreTotalDeReservationEnCours["C"]?>
    </br>
    
</div>
        
        
<?php include_once '_fin.inc.php'; ?>

