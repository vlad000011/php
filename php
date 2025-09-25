<?php


mb_internal_encoding('UTF-8');

$goodbye_count = 0;

echo "ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!\n"; 

while (true) {
   
    echo "> ";

    $line = fgets(STDIN);
    if ($line === false) { // EOF
       
        echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
        break;
    }

   
    $raw = rtrim($line, "\r\n");

    
    $trimmed = trim($raw);

    
    if ($trimmed === '') {
        $goodbye_count = 0;
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
        continue;
    }

   
    if (mb_strtoupper($trimmed) === 'ПОКА!') {
        $goodbye_count += 1;
        if ($goodbye_count >= 3) {
            echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
            break;
        } else {
            
            $year = mt_rand(1930, 1950);
            echo "НЕТ, НИ РАЗУ С {$year} ГОДА!\n";
            continue;
        }
    } else {
       
        $goodbye_count = 0;
    }

    
    $no_space_right = rtrim($raw); 
    $lastChar = mb_substr($no_space_right, mb_strlen($no_space_right) - 1, 1);

    if ($lastChar === '!') {
        $year = mt_rand(1930, 1950);
        echo "НЕТ, НИ РАЗУ С {$year} ГОДА!\n";
    } else {
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
    }
}
