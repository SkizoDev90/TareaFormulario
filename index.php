<?php 
    require_once 'añadirDatos.php';
    require_once 'cargar.php'; 
    require_once 'funcionesBd.php';

    $genero = cargarGen();
    $datosCargadosSelect = new Select();
    $datosCargadosCheck = new Check();

    $resultado=$datosCargadosSelect->cargarDatos();
    $titulos=$datosCargadosCheck->cargarCheck();

?>
<html>
    <head>
        <title>Registro</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="estiloForm1.css">
    </head>
    <body>
        <h1><i>Registro de usuario</i></h1>
        <form action="datos.php" method="post">
            <fieldset id="filFuera" style="background-color: blanchedalmond;">
                <legend>Datos de Registro</legend><br>
                <fieldset>
                    <legend>Datos personales</legend><br>
                    <input type="text" name="named" placeholder="Nombre"><br><br>
                    <input type="text" name="aped" placeholder="Apellidos"><br><br>
                    <input type="email" name="mail" placeholder="Email"><br><br>
                    <!--Fecha-->
                    <label><u>Fecha de nacimiento</u></label><br><br>
                    <input type="date" name="fech"><br><br>
                    <input type="tel" name="phone" placeholder="Teléfono" ><br><br>
                    <!--Select-->
                    <!--Radio Genero-->
                    <label><u>Sexo</u> :</label><br/>
                    <div id="genero">
                        <?php 
                            foreach($genero as $indice => $tipo){
                                echo '<input type="radio" name="genero" value="'.$indice.'">'.$tipo.'<br>';
                            }
                        ?>
                    </div>
                </fieldset>
                <fieldset>
                    <legend>Datos complementarios</legend>
                    <!--Select Temas-->
                    <label><u>Temas de interés</u></label><br><br>
                    <select name="temas">
                    <?php
                        while($fila=$resultado->fetch_array()){
                            echo '<option value="'.$fila['idTema'].'">'.$fila['nombreTema'].'</option>';
                            echo $fila['nombreTema']; //No sale por pantalla pero en el f12
                        };
                    ?>
                    </select></br>
                    <!--Check Titulos-->
                    <label><u>Estudios</u></label><br><br>
                    <div>
                        <?php 
                            while($filaC=$titulos->fetch_array()){
                                echo '<input type="checkbox" name="estudios[]" value="'.$filaC['idEstudio'].'">'.$filaC['nombreEstu'].'<br>';
                            }
                        ?>
                    </div>
                </fieldset>
                <fieldset id="pwdCaj">
                    <legend>Datos de Conexion</legend>
                    <input type="password" name="pwd" placeholder="Password"><br><br>
                    <input type="password" name="pwdC" placeholder="Confirm Password"><br><br>
                    <!--Check-->
                    <input type="checkbox" name="legal">He leido los terminos legales y condiciones de uso<br><br>
                </fieldset>
                <!--Enviar y reset-->
                <button id="regis" type="submit">Registrar</button>
                <button type="reset">Limpiar</button>
            </fieldset> 
        </form>
    </body>
</html>         