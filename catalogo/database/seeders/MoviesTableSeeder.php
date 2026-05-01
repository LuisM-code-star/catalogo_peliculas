<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie; // <--- ¡IMPORTANTE! Importar el modelo
use Faker\Factory as Faker; // <--- Importar Faker

class MoviesTableSeeder extends Seeder
{
 public function run(): void 
{ 
    // Limpiamos la tabla para que no se dupliquen al ejecutar el comando
    Movie::truncate(); 

    // 1. El Protegido
    Movie::create([ 
        'title' => 'El Protegido', 
        'synopsis' => 'Un guardia de seguridad emerge ileso de un terrible accidente ferroviario, lo que lo lleva a descubrir que tiene habilidades extraordinarias.', 
        'year' => 2000, 
        'cover' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRU-SBQ2IPSUfv0qU-Y2W7wy-NoNhHk_cVA4Q&s' 
    ]);

    // 2. Titanic
    Movie::create([ 
        'title' => 'Titanic', 
        'synopsis' => 'Un artista pobre y una joven de clase alta se enamoran a bordo del lujoso e infortunado RMS Titanic.', 
        'year' => 1997, 
        'cover' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ1tsdGOJ8MrF_BOQmIc7PG7-MwABc6bxXJwg&s' 
    ]);

    // 3. Pulp Fiction
    Movie::create([ 
        'title' => 'Pulp Fiction', 
        'synopsis' => 'Las vidas de dos sicarios de la mafia, un boxeador, la esposa de un gánster y dos bandidos se entrelazan en cuatro historias de violencia y redención.', 
        'year' => 1994, 
        'cover' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRmoAsv32hwCtuSNV1LuSB92dxUkMsxdW_djQ&s' 
    ]);

    // 4. El laberinto del Fauno
    Movie::create([ 
        'title' => 'El laberinto del Fauno', 
        'synopsis' => 'En la España de 1944, una niña fascinada con los cuentos de hadas es enviada junto a su madre a vivir con su cruel padrastro militar.', 
        'year' => 2006, 
        'cover' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRd4HFs_O-zUfMJmz3lkNF894Guwrww8JkYcQ&s' 
    ]);

    // 5. John Wick
    Movie::create([ 
        'title' => 'John Wick', 
        'synopsis' => 'Un exasesino a sueldo sale de su retiro para rastrear a los gánsteres que mataron a su perro y le robaron todo.', 
        'year' => 2014, 
        'cover' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQGqiBEmSnPJqk4qh2gqAYHjbAokX-ndX39XQ&s' 
    ]);

    // 6. Star Wars episodio I: La amenaza fantasma
    Movie::create([ 
        'title' => 'Star Wars episodio I: La amenaza fantasma', 
        'synopsis' => 'Dos caballeros Jedi escapan de un bloqueo hostil para encontrar aliados y se encuentran con un niño que podría traer el equilibrio a la Fuerza.', 
        'year' => 1999, 
        'cover' => 'https://static.wikia.nocookie.net/esstarwars/images/d/dd/EpIMR.jpg/revision/latest?cb=20061205164719' 
    ]);

    // 7. La tumba de las luciérnagas
    Movie::create([ 
        'title' => 'La tumba de las luciérnagas', 
        'synopsis' => 'Dos hermanos luchan por sobrevivir en Japón durante los últimos meses de la Segunda Guerra Mundial.', 
        'year' => 1988, 
        'cover' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQp9Q_Lxkx0yYkK-NNgmateksVxs2f6osCr-Q&s' 
    ]);

    // 8. Una mente brillante
    Movie::create([ 
        'title' => 'Una mente brillante', 
        'synopsis' => 'Después de que John Nash, un brillante matemático, acepta un trabajo secreto en criptografía, su vida se convierte en una pesadilla.', 
        'year' => 2001, 
        'cover' => 'https://m.media-amazon.com/images/M/MV5BMDlmOTE4M2YtZDI4OS00ZmQ4LWE4NGUtNjMxODliNTQ2ZWE5XkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg' 
    ]);

    // 9. Mente indomable
    Movie::create([ 
        'title' => 'Mente indomable', 
        'synopsis' => 'Will Hunting, un genio de las matemáticas de clase trabajadora, recibe ayuda de un psicólogo para encontrar su dirección en la vida.', 
        'year' => 1997, 
        'cover' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS4zZvdDnYASCPn0X4TCUr9xgjLYAlkO7hO_w&s' 
    ]);

    // 10. El Resplandor
    Movie::create([ 
        'title' => 'El Resplandor', 
        'synopsis' => 'Una familia se queda en un hotel aislado durante el invierno donde una presencia espiritual influye en el padre hacia la violencia.', 
        'year' => 1980, 
        'cover' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTp71AKHOQmjaSR950Ywf565FKsBF5wwAOMew&s' 
    ]);
}
}