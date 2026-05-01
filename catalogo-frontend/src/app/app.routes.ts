// import { Routes } from '@angular/router';
// import { MoviesComponent } from './components/movies/movies'; 
// import { MovieComponent } from './components/movie/movie';

// export const routes: Routes = [
//   { path: '', component: MoviesComponent },          // Lista principal
//   { path: 'nuevo', component: MovieComponent },       // Formulario agregar
//   { path: 'editar/:id', component: MovieComponent },  // Formulario editar
// ];

import { Routes } from '@angular/router';
import { IndexComponent } from './components/index/index';
import { MoviesComponent } from './components/movies/movies';
import { MovieComponent } from './components/movie/movie';

export const routes: Routes = [
  { path: '', component: IndexComponent },
  { path: 'movies', component: MoviesComponent },
  // { path: 'add', component: MovieComponent },
  // { path: 'edit/:id', component: MovieComponent },
  { path: 'nuevo', component: MovieComponent },       // Formulario agregar
  { path: 'editar/:id', component: MovieComponent },  // Formulario editar
  { path: '**', redirectTo: '' }
];