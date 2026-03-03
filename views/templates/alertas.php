<?php
    // Los alertas son un arreglo asociativo
    foreach($alertas as $key => $alerta):
        foreach($alerta as $mensaje):
?>

    <div class="alerta <?php echo $key; ?>"><?php echo $mensaje; ?></div>

<?php
        endforeach;
    endforeach
?>
