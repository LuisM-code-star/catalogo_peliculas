import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable({ providedIn: 'root' })
export class MovieService {
  private API_URL = 'http://127.0.0.1:8000/api/movies';

  constructor(private http: HttpClient) { }

  // GET: Obtener todas
  getMovies(): Observable<any> { return this.http.get(this.API_URL); }

  // POST: Crear
  addMovie(movie: any): Observable<any> { return this.http.post(this.API_URL, movie); }

  // PUT: Actualizar
  updateMovie(id: number, movie: any): Observable<any> { 
    return this.http.put(`${this.API_URL}/${id}`, movie); 
  }

  // DELETE: Borrar
  deleteMovie(id: number): Observable<any> { 
    return this.http.delete(`${this.API_URL}/${id}`); 
  }
}