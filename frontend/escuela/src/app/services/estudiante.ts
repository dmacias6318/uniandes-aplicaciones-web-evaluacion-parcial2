import { HttpClient } from '@angular/common/http';
import { inject, Service } from '@angular/core';
import { Observable } from 'rxjs';
import { IEstudiante } from '../interfases/iestudiante';

@Service()
export class Estudiante {

    ruta: string = 'http://localhost/sexto/evaluacion2/backend/estudiantes.php';

    private readonly _http = inject(HttpClient)

    todos(): Observable<IEstudiante[]> {
        return this._http.get<IEstudiante[]>(this.ruta, { withCredentials: true })
    }
    uno(id: number): Observable<IEstudiante> {
        return this._http.get<IEstudiante>(`${this.ruta}?id=${id}`, { withCredentials: true })
    }
    insertar(estudiante: IEstudiante): Observable<IEstudiante> {
        return this._http.post<IEstudiante>(this.ruta, estudiante, { withCredentials: true })
    }
    editar(estudiante: IEstudiante): Observable<IEstudiante> {
        return this._http.put<IEstudiante>(`${this.ruta}?id=${estudiante.estudiante_id}`, estudiante, { withCredentials: true })
    }
    eliminar(id: number): Observable<void> {
        return this._http.delete<void>(`${this.ruta}?id=${id}`, { withCredentials: true })
    }

}
