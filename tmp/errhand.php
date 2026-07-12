<?php
$idUsr = 3;
?>
<script>
    let iduser = "<?php echo $idUsr; ?>";
    console.log("ID User:", iduser);
    console.log("Tipo:", typeof iduser);
    console.log("¿Es literal PHP?", iduser === "<?php echo $idUsr; ?>");
</script>