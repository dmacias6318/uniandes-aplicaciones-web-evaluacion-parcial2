import { ChangeDetectorRef, Component, OnInit } from '@angular/core';
import { Asignacion } from '../../services/asignacion';
import { IAsignacion } from '../../interfases/iasignacion';
import { RouterLink } from '@angular/router';
import Swal from 'sweetalert2';

@Component({
  imports: [RouterLink],
  selector: 'app-asignaciones',
  styleUrl: './asignaciones.css',
  templateUrl: './asignaciones.html',
})
export class Asignaciones implements OnInit {

  listaAsignaciones: IAsignacion[] = []
  mensajeEstado: string | null = null
  cargando = true

  constructor(
    private _asignacionServicio: Asignacion,
    private _cdr: ChangeDetectorRef

  ) { }

  ngOnInit(): void {
    this.cargarLista()
  }

  cargarLista() {
    this.cargando = true
    this.mensajeEstado = null
    this._asignacionServicio.todos().subscribe(
      {
        next: datos => {
          this.listaAsignaciones = datos
          this.cargando = false
          this._cdr.detectChanges()
        },
        error: error => {
          console.log(error)
          this.cargando = false
          this.mensajeEstado = 'No se pudo cargar la lista de asignaciones. Verifica que el backend esté en ejecución.'
          this._cdr.detectChanges()
        }
      }
    )
  }

  nombreProfesor(asignacion: IAsignacion): string {
    return `${asignacion.profesor_nombre ?? ''} ${asignacion.profesor_apellido ?? ''}`.trim()
  }

  async eliminar(asignacion: IAsignacion) {
    if (!asignacion.asignacion_id) {
      return
    }
    const resultado = await Swal.fire({
      title: `¿Eliminar la asignación de ${asignacion.materia} (${asignacion.grado})?`,
      text: 'Esta acción no se puede deshacer.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Sí, eliminar',
      cancelButtonText: 'Cancelar',
      confirmButtonColor: '#dc3545',
      cancelButtonColor: '#6c757d'
    })

    if (!resultado.isConfirmed) {
      return
    }

    this._asignacionServicio.eliminar(asignacion.asignacion_id).subscribe(
      {
        next: () => {
          Swal.fire({
            title: 'Eliminada',
            text: 'La asignación fue eliminada.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
          })
          this.cargarLista()
        },
        error: error => {
          console.log(error)
          Swal.fire({
            title: 'Error',
            text: 'Ocurrio un error al eliminar.',
            icon: 'error'
          })
        }
      }
    )
  }


}
