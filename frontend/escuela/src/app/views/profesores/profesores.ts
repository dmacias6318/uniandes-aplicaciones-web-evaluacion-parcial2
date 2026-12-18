import { ChangeDetectorRef, Component, OnInit } from '@angular/core';
import { Profesor } from '../../services/profesor';
import { IProfesor } from '../../interfases/iprofesor';
import { RouterLink } from '@angular/router';
import Swal from 'sweetalert2';

@Component({
  imports: [RouterLink],
  selector: 'app-profesores',
  styleUrl: './profesores.css',
  templateUrl: './profesores.html',
})
export class Profesores implements OnInit {

  listaProfesores: IProfesor[] = []
  mensajeEstado: string | null = null
  cargando = true

  constructor(
    private _profesorServicio: Profesor,
    private _cdr: ChangeDetectorRef

  ) { }

  ngOnInit(): void {
    this.cargarLista()
  }

  cargarLista() {
    this.cargando = true
    this.mensajeEstado = null
    this._profesorServicio.todos().subscribe(
      {
        next: datos => {
          this.listaProfesores = datos
          this.cargando = false
          this._cdr.detectChanges()
        },
        error: error => {
          console.log(error)
          this.cargando = false
          this.mensajeEstado = 'No se pudo cargar la lista de profesores. Verifica que el backend esté en ejecución.'
          this._cdr.detectChanges()
        }
      }
    )
  }

  async eliminar(profesor: IProfesor) {
    if (!profesor.profesor_id) {
      return
    }
    const resultado = await Swal.fire({
      title: `¿Eliminar a ${profesor.nombre} ${profesor.apellido}?`,
      text: 'Esta acción no se puede deshacer. Si tiene asignaciones, elimínalas primero.',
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

    this._profesorServicio.eliminar(profesor.profesor_id).subscribe(
      {
        next: () => {
          Swal.fire({
            title: 'Eliminado',
            text: 'El profesor fue eliminado.',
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
