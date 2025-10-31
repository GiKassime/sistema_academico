<?php 

class PerfilService {
    public function validar(array $foto){
        $erros = array();
        if($foto["size"] <= 0){
            array_push($erros,"Nenhuma foto enviada"); 
        }
        return $erros;
        
    }
}

?>