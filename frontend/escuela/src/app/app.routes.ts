import { Routes } from '@angular/router';
import { Estudiantes } from './views/estudiantes/estudiantes';
import { NuevoEstudiante } from './views/estudiantes/nuevo-estudiante/nuevo-estudiante';
import { Profesores } from './views/profesores/profesores';
import { NuevoProfesor } from './views/profesores/nuevo-profesor/nuevo-profesor';
import { Asignaciones } from './views/asignaciones/asignaciones';
import { NuevaAsignacion } from './views/asignaciones/nueva-asignacion/nueva-asignacion';
import { Login } from './views/login/login';
import { authGuard } from './guards/auth.guard';

export const routes: Routes = [
    { path: 'login', component: Login },
    { path: '', redirectTo: '/estudiantes', pathMatch: 'full' },
    { path: 'estudiantes', component: Estudiantes, canActivate: [authGuard] },
    { path: 'nuevo-estudiante', component: NuevoEstudiante, canActivate: [authGuard] },
    { path: 'editar-estudiante/:id', component: NuevoEstudiante, canActivate: [authGuard] },
    { path: 'profesores', component: Profesores, canActivate: [authGuard] },
    { path: 'nuevo-profesor', component: NuevoProfesor, canActivate: [authGuard] },
    { path: 'editar-profesor/:id', component: NuevoProfesor, canActivate: [authGuard] },
    { path: 'asignaciones', component: Asignaciones, canActivate: [authGuard] },
    { path: 'nueva-asignacion', component: NuevaAsignacion, canActivate: [authGuard] },
    { path: 'editar-asignacion/:id', component: NuevaAsignacion, canActivate: [authGuard] },
    { path: '**', redirectTo: '/estudiantes' }
];
