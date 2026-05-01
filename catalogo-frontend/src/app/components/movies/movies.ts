import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common'; 
import { RouterModule } from '@angular/router'; 
import { MovieService } from '../../services/movie.service';

@Component({
  selector: 'app-movies',
  standalone: true,
  imports: [CommonModule, RouterModule],
  providers: [MovieService],
  templateUrl: './movies.html',
  styleUrl: './movies.css',
})
export class MoviesComponent implements OnInit {
  
  listaPeliculas: any[] = [];

  constructor(private movieService: MovieService) {}

  ngOnInit(): void {
    this.obtenerPeliculas();
  }

  // Encapsulamos la carga para poder reutilizarla después de borrar
  obtenerPeliculas(): void {
    this.movieService.getMovies().subscribe({
      next: (data: any) => {
        this.listaPeliculas = data;
      },
      error: (err: any) => {
        console.error('Error al conectar con la API de Laravel', err);
      }
    });
  }

  // Función para eliminar vinculada al botón de la vista
  eliminar(id: number): void {
    if (confirm('¿Estás seguro de que deseas eliminar esta película de la base de datos?')) {
      this.movieService.deleteMovie(id).subscribe({
        next: () => {
          // Si se borra con éxito en Laravel, filtramos la lista localmente
          this.listaPeliculas = this.listaPeliculas.filter(movie => movie.id !== id);
          console.log('Película eliminada correctamente');
        },
        error: (err: any) => {
          console.error('Error al intentar eliminar:', err);
          alert('No se pudo eliminar la película.');
        }
      });
    }
  }
}