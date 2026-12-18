import { ChangeDetectorRef, Component, OnInit } from '@angular/core';
import { Estudiante } from '../../services/estudiante';
import { IEstudiante } from '../../interfases/iestudiante';
import { RouterLink } from '@angular/router';
import Swal from 'sweetalert2';

@Component({
  imports: [RouterLink],
  selector: 'app-estudiantes',
  styleUrl: './estudiantes.css',
  templateUrl: './estudiantes.html',
})
export class Estudiantes implements OnInit {

  listaEstudiantes: IEstudiante[] = []
  mensajeEstado: string | null = null
  cargando = true

  constructor(
    private _estudianteServicio: Estudiante,
    private _cdr: ChangeDetectorRef

  ) { }

  ngOnInit(): void {
    this.cargarLista()
  }

  cargarLista() {
    this.cargando = true
    this.mensajeEstado = null
    this._estudianteServicio.todos().subscribe(
      {
        next: datos => {
          this.listaEstudiantes = datos
          this.cargando = false
          this._cdr.detectChanges()
        },
        error: error => {
          console.log(error)
          this.cargando = false
          this.mensajeEstado = 'No se pudo cargar la lista de estudiantes. Verifica que el backend esté en ejecución.'
          this._cdr.detectChanges()
        }
      }
    )
  }

  fechaCorta(fecha: string | null): string {
    if (!fecha) {
      return ''
    }
    const partes = fecha.split('-')
    return partes.length === 3 ? `${partes[2]}/${partes[1]}/${partes[0]}` : fecha
  }

  async eliminar(estudiante: IEstudiante) {
    if (!estudiante.estudiante_id) {
      return
    }
    const resultado = await Swal.fire({
      title: `¿Eliminar a ${estudiante.nombre} ${estudiante.apellido}?`,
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

    this._estudianteServicio.eliminar(estudiante.estudiante_id).subscribe(
      {
        next: () => {
          Swal.fire({
            title: 'Eliminado',
            text: 'El estudiante fue eliminado.',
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
