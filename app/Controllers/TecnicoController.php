<?php 
declare(strict_types=1);

namespace App\Controllers;

class TecnicoController{
    public function index():void{
         $tecnicos = [
            ['id' => '1','nome' => 'FiLu','funcao' => 'Suporte Nível 1'],
            ['id' => '2','nome' => 'GadoGol','funcao' => 'Redes e Infraestrura'],
            ['id' => '3','nome' => 'Caue Lemos','funcao' => 'Suporte Nível 2']
        ];
        foreach($tecnicos as $tecnico){
            echo "ID: {$tecnico['id']}<br>";
            echo "Nome: {$tecnico['nome']}<br>";
            echo "funcao: {$tecnico['funcao']}<br><br>";
        }
    }

    public function perfil(string $id):void{
        echo "<h1>Consulta de Tecnico</h1>";
        echo "<p>Consultando o  tecnico <b>ID: {$id}</b>";
    }
}

?>
