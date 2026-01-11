 <?php

 $word1 = [
    'vodtro', 67, 'essere', 'colle', 'mi','sempre', [
        'oscura', 'era', 89, ['mezzo', 'E'],
        'ritrovai', 'per'
    ],
    'diritta'
]; 
$word2 = [
    'elemento1' => 25.89,
    'elemento2' => 'possa',
    'elemento3' => [
        'Virgilio',
        'Favore',
        'favore',
        ['fortuna']
    ],
    'fine' => '!'
];

$word1[]= 'la';
$word1[]= 'a';
//print_r($word1);
//print_r($word2);

$result = $word1 [6][3][1] . " " . $word2['elemento2'] . " " . $word1[8] . " " . $word2 ['elemento3'][3][0] . " " . $word1 [2] . " " . $word1[5] . " " . $word1[9] . " " . $word1[0] . " " . $word2['elemento3'][2] . $word2['fine'] . " \n"; 
echo $result;