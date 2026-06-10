<?php

$pessoas = [
    [
        'id' => '1',
        'nome' => 'rubens',
        'idade' => '18',
        'trabalho' => 'marçupial',
        'salario' => '0,10'
    ],
    [
        'id' => '2',
        'nome' => 'ambrosio',
        'idade' => '20',
        'trabalho' => 'jose motocicletas',
        'salario' => '1,00'
    ],
    [
        'id' => '3',
        'nome' => 'felipe neto',
        'idade' => '22',
        'trabalho' => 'Bateria mourA',
        'salario' => '20,00'
    ],
    [
        'id' => '4',
        'nome' => 'felps',
        'idade' => '25',
        'trabalho' => 'youtuber',
        'salario' => '100,00'
    ],
    [
        'id' => '5',
        'nome' => 'luccas neto',
        'idade' => '21',
        'trabalho' => 'administrador',
        'salario' => '700,00'
    ],
    [
        'id' => '6',
        'nome' => 'eis que leto',
        'idade' => '36',
        'trabalho' => 'vilão',
        'salario' => '1.230,00'
    ],
    [
        'id' => '7',
        'nome' => 'enzo',
        'idade' => '12',
        'trabalho' => 'herdeiro',
        'salario' => '6.700,00'
    ],
    [
        'id' => '8',
        'nome' => 'Kelmer',
        'idade' => '69',
        'trabalho' => 'milhonario',
        'salario' => '4.000.000,00'
    ],
    [
        'id' => '9',
        'nome' => 'Lula',
        'idade' => '80',
        'trabalho' => 'presidente do bostil',
        'salario' => '1.000.000.000.000.000,00'
    ],
    [
        'id' => '10',
        'nome' => 'Deus',
        'idade' => '1.000.000.000.000',
        'trabalho' => 'divindade',
        'salario' => '3.333.333.333.333.333.333.333.333.333.333.333,33'
    ]
]



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <table>
        <tr>
            <th>id</th>
            <th>nome</th>
            <th>idade</th>
            <th>trabalho</th>
            <th>salario</th>
        </tr>
       <?php foreach($pessoas as $pessoas):?>
        <tr>
            <td><?php echo $pessoas ['id']?></td>
            <td><?php echo $pessoas ['nome']?></td>
            <td><?php echo $pessoas ['idade']?></td>
            <td><?php echo $pessoas ['trabalho']?></td>
            <td><?php echo $pessoas ['salario']?></td>
        </tr>
        <?php endforeach?>
    </table>
</body>
</html>