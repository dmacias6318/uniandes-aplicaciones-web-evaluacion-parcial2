import { HttpClient } from '@angular/common/http';
import { inject, Service } from '@angular/core';
import { Observable } from 'rxjs';
import { IAsignacion } from '../interfases/iasignacion';

@Service()
export class Asignacion {

    ruta: string = 'http://localhost/sexto/evaluacion2/backend/asignaciones.php';

    private readonly _http = inject(HttpClient)

    todos(): Observable<IAsignacion[]> {
        return this._http.get<IAsignacion[]>(this.ruta, { withCredentials: true })
    }
    uno(id: number): Observable<IAsignacion> {
        return this._http.get<IAsignacion>(`${this.ruta}?id=${id}`, { withCredentials: true })
    }
    insertar(asignacion: IAsignacion): Observable<IAsignacion> {
        return this._http.post<IAsignacion>(this.ruta, asignacion, { withCredentials: true })
    }
    editar(asignacion: IAsignacion): Observable<IAsignacion> {
        return this._http.put<IAsignacion>(`${this.ruta}?id=${asignacion.asignacion_id}`, asignacion, { withCredentials: true })
    }
    eliminar(id: number): Observable<void> {
        return this._http.delete<void>(`${this.ruta}?id=${id}`, { withCredentials: true })
    }

}
