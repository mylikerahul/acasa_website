


<?php 

if($exception){
    echo "<h3>Opp's Something went wrong</h3>";
    echo $exception->getMessage();
    echo "<br>";
    echo "on line ".$exception->getLine();
    echo "<br>";
    echo "<a href='https://www.acasa.ae/' > Go To Home</a>";
    ?>
    <script> 
    var message = "<?php echo $exception->getMessage() ?>";
    message+= " \n on line <?php echo $exception->getLine() ?>"
    alert(message);
    </script>
    <?php
}

?>