import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { ActivatedRoute, Router, RouterModule } from '@angular/router';
import { MovieService } from '../../services/movie.service';

@Component({
  selector: 'app-movie',
  standalone: true,
  imports: [CommonModule, FormsModule, RouterModule],
  providers: [MovieService],
  templateUrl: './movie.html',
  styleUrl: './movie.css',
})
export class MovieComponent implements OnInit {
  // Objeto que se vincula al formulario
  pelicula: any = {
    title: '',
    synopsis: '',
    year: 2026,
    cover: ''
  };

  esEdicion: boolean = false;

  constructor(
    private movieService: MovieService,
    private router: Router,
    private route: ActivatedRoute
  ) {}

  ngOnInit(): void {
    // Verificamos si hay un ID en la URL (para saber si es edición)
    const id = this.route.snapshot.params['id'];
    if (id) {
      this.esEdicion = true;
      this.obtenerPelicula(id);
    }
  }

  obtenerPelicula(id: number): void {
    // Aquí usamos el método show de tu API de Laravel
    this.movieService.getMovies().subscribe((data: any[]) => {
      const encontrada = data.find(m => m.id == id);
      if (encontrada) {
        this.pelicula = encontrada;
      }
    });
  }

  guardar(): void {
    if (this.esEdicion) {
      // Llamada al servicio PUT
      this.movieService.updateMovie(this.pelicula.id, this.pelicula).subscribe({
        next: () => this.finalizar(),
        error: (err) => console.error('Error al actualizar', err)
      });
    } else {
      // Llamada al servicio POST
      this.movieService.addMovie(this.pelicula).subscribe({
        next: () => this.finalizar(),
        error: (err) => console.error('Error al guardar', err)
      });
    }
  }

  private finalizar(): void {
    alert(this.esEdicion ? '¡Película actualizada!' : '¡Película agregada!');
    this.router.navigate(['/']); // Regresa al catálogo automáticamente
  }
}