import { HttpClient } from '@angular/common/http';
import { inject, Service } from '@angular/core';
import { Observable } from 'rxjs';
import { IProfesor } from '../interfases/iprofesor';

@Service()
export class Profesor {

    ruta: string = 'http://localhost/sexto/evaluacion2/backend/profesores.php';

    private readonly _http = inject(HttpClient)

    todos(): Observable<IProfesor[]> {
        return this._http.get<IProfesor[]>(this.ruta, { withCredentials: true })
    }
    uno(id: number): Observable<IProfesor> {
        return this._http.get<IProfesor>(`${this.ruta}?id=${id}`, { withCredentials: true })
    }
    insertar(profesor: IProfesor): Observable<IProfesor> {
        return this._http.post<IProfesor>(this.ruta, profesor, { withCredentials: true })
    }
    editar(profesor: IProfesor): Observable<IProfesor> {
        return this._http.put<IProfesor>(`${this.ruta}?id=${profesor.profesor_id}`, profesor, { withCredentials: true })
    }
    eliminar(id: number): Observable<void> {
        return this._http.delete<void>(`${this.ruta}?id=${id}`, { withCredentials: true })
    }

}
