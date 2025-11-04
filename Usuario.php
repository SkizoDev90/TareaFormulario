<?php
    require_once "datos.php";
    require_once "Servidor/conexion.php";
    class Usuario extends Conexion{
        private $name;
        private $aped;
        private $mail;
        private $genero;
        private $temas;
        private $estudios=[];
        private $fech;
        private $phone;
        private $pwd;
        public function __construct($name,$aped,$mail,$genero,$temas,$estudios,$fech,$phone,$pwd){
            parent::__construct();
            $this->name=$name;
            $this->aped=$aped;
            $this->mail=$mail;
            $this->genero=$genero;
            $this->estudios=$estudios;
            $this->fech=$fech;
            $this->phone=$phone;
            $this->temas=$temas;
            $this->pwd=$pwd;
        }
        public function insertar(){
            //si hay algo en el array del check 
            $fecha = empty($this->fech) ? "NULL" : "'$this->fech'";
            $valor_genero = empty($this->genero) ? "NULL" : "'$this->genero'";

            try{
                $this->conexion->select_db("usuario");
                $sql="INSERT INTO registro (nombre,apellidos,email,fechaNac,tlf,sex,pwd,idTema)VALUES('".$this->name."','".$this->aped."','".$this->mail."',".$fecha.",'".$this->phone."',".$valor_genero.",'".$this->pwd."',".$this->temas.");";
                if($this->conexion->query($sql)){
                    if($this->conexion->affected_rows > 0){
                        //si tenemos estudios los introducimos sino nada
                        if(isset($this->estudios)){
                            //buscamos el id que corresponde con el nombre introducido
                            $ultimoId=$this->conexion->insert_id;
                            //recorremos $estudios ya que es un array y vamos insertando tantas filas como elementos del array
                            foreach($this->estudios as $valor){
                                $sqlE = "INSERT INTO estudios_usuario (idUsuario,idEstudio) VALUES (".$ultimoId.",".$valor.");";
                                //Si por lo que sea no se hace la query devuelve el error
                                if(!$resultado=$this->conexion->query($sqlE)){echo "Error: ". $this->conexion->error;};
                            };
                            echo "Registro Completado";
                        }
                    }else{
                        echo "Error: Al buscar por ese nombre";
                    };
                }else{
                    echo "No se han realizado cambios";
                };
            }catch(mysqli_sql_exception $error){
                if($error->getCode() == 1062){
                    echo "Hay un clave duplicada";
                }
            }
        }
    }
?>