<?php
if (!isset($GLOBALS["autorizado"])) {
    include("index.php");
    exit;
} else {
    if (!empty($_POST)) {
        
        $errors                 = array();
        $this->mensaje['error'] = array();
        $email                  = isset($_REQUEST["email"]) ? trim($_REQUEST["email"]) : "";
        $_REQUEST["email"]      = $email;
        $_REQUEST["nombre2"]    = isset($_REQUEST["nombre2"]) ? trim($_REQUEST["nombre2"]) : "";
        $_REQUEST["apellido2"]  = isset($_REQUEST["apellido2"]) ? trim($_REQUEST["apellido2"]) : "";
        $_REQUEST["nui"]        = isset($_REQUEST["nui"]) ? strtoupper(trim($_REQUEST["nui"])) : "";
        $this->data['nombre']   = $nombre = isset($_POST["nombre"]) ? trim($_POST["nombre"]) : "";
        $this->data['apellido'] = $apellido = isset($_POST["apellido"]) ? trim($_POST["apellido"]) : "";
        $password               = isset($_POST["password"]) ? trim($_POST["password"]) : "";
        $confirm_pass           = isset($_POST["passwordc"]) ? trim($_POST["passwordc"]) : "";
        $birthday               = "";

        if ($email <> "") {
            if (!$this->inspector->isValidEmail($email)) {
                $this->mensaje['error'][] = "- Por favor ingresa un email valido";
            } else {
                $cadena_sql = $this->sql->get("searchEmail", $email);
                $registro   = $this->resource->execute($cadena_sql, "busqueda");
                
                if (is_array($registro)) {
                    $this->mensaje['error'][] = "- Ya tenemos un registro con este correo.";
                }
            }
        }
        
        if ($password <> "") {
            if ($this->inspector->minMaxRange(5, 25, $password)) {
                $this->mensaje['error'][] = "- La clave debe tener entre 5 y 25 caracteres";
            }
            if ($password != $confirm_pass) {
                $this->mensaje['error'][] = "- La confirmacion de la clave no coincide";
            }
        }
        
        if (!isset($_REQUEST["role"]) || !is_array($_REQUEST["role"])) {
            $this->mensaje['error'][] = "- Se debe seleccionar un rol para el usuario";
        }
        
        if (!isset($_REQUEST["identificacion"]) || $_REQUEST["identificacion"] == "") {
            $this->mensaje['error'][] = "- El numero de identificacion es obligatorio";
        }

        $_REQUEST["usersede"] = "";
        if (isset($_POST["course"]) && is_array($_POST["course"]) && isset($_POST["course"][0]) && $_POST["course"][0] !== "") {
            $cadena_sql = $this->sql->get("getCursoById", $_POST["course"][0]);
            $curso      = $this->resource->execute($cadena_sql, "busqueda");
            if (is_array($curso) && isset($curso[0]["IDSEDE"])) {
                $_REQUEST["usersede"] = $curso[0]["IDSEDE"];
            }
        }
        if ($_REQUEST["usersede"] === "") {
            $this->mensaje['error'][] = "- Se debe seleccionar un curso";
        }
        
        $registro = false;
        if (isset($_REQUEST["identificacion"]) && $_REQUEST["identificacion"] !== "") {
            $cadena_sql = $this->sql->get("searchUserByIdent", $_REQUEST["identificacion"]);
            $registro   = $this->resource->execute($cadena_sql, "busqueda");
        }
        
        if (is_array($registro)) {
            $this->mensaje['error'][] = "- Ya tenemos un registro con este numero de identificacion.";
        }
        
        if (count($this->mensaje['error']) == 0) {
            
            $_REQUEST['estado'] = isset($_REQUEST['estado']) ? $_REQUEST['estado'] : "1";
            
            $cadena_sql = $this->sql->get("insertUser", $_REQUEST);
            $result     = $this->resource->execute($cadena_sql, "");
            
            $cadena_sql = $this->sql->get("searchUserByIdent", $_REQUEST["identificacion"]);
            $id         = $this->resource->execute($cadena_sql, "busqueda");
            if (!is_array($id) || !isset($id[0]['id_usuario'])) {
                $this->mensaje['error'][] = "- No fue posible crear el registro";
                return $this->status = FALSE;
            }
            $id         = $id[0]['id_usuario'];
            
            $this->new_id = $id;
            
            $cadena_sql = $this->sql->get("EliminarSubsistema", $id);
            $result     = $this->resource->execute($cadena_sql, "");
            
            if (isset($_POST["role"]) && is_array($_POST["role"])) {
                foreach ($_POST["role"] as $name => $value) {
                    $cadena_sql = $this->sql->get("insertarSubsistema", array(
                        "id" => $id,
                        "subsistema" => $value
                    ));
                    $registro   = $this->resource->execute($cadena_sql, "");
                }
            }
            
            $cadena_sql = $this->sql->get("EliminarCursos", $id);
            $result     = $this->resource->execute($cadena_sql, "");
            
            if (isset($_POST["course"]) && is_array($_POST["course"])) {
                foreach ($_POST["course"] as $name => $value) {
                    $cadena_sql = $this->sql->get("insertarCurso", array(
                        "id" => $id,
                        "curso" => $value
                    ));
                    $registro   = $this->resource->execute($cadena_sql, "");
                }
            }
            $this->mensaje['exito'][] = "El registro fue exitoso";
            return $this->status = TRUE;
            
        } else {
            return $this->status = FALSE;
        }
    } else {
        return $this->status = FALSE;
    }
    return $this->status = TRUE;
}