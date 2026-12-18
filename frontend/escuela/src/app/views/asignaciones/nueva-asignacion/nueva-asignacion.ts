import { ChangeDetectorRef, Component, OnInit } from '@angular/core';
import { FormBuilder, FormGroup, ReactiveFormsModule, Validators } from '@angular/forms';
import { ActivatedRoute, Router, RouterLink } from '@angular/router';
import Swal from 'sweetalert2';
import { IAsignacion } from '../../../interfases/iasignacion';
import { IProfesor } from '../../../interfases/iprofesor';
import { GRADOS, MATERIAS } from '../../../interfases/catalogos';
import { Asignacion } from '../../../services/asignacion';
import { Profesor } from '../../../services/profesor';

@Component({
  imports: [ReactiveFormsModule, RouterLink],
  selector: 'app-nueva-asignacion',
  styleUrl: './nueva-asignacion.css',
  templateUrl: './nueva-asignacion.html',
})
export class NuevaAsignacion implements OnInit {

  frmAsignaciones: FormGroup;
  id: number = 0;
  grados: string[] = GRADOS;
  materias: string[] = MATERIAS;
  listaProfesores: IProfesor[] = []

  constructor(private fb: FormBuilder, private readonly _asignacionServicio: Asignacion,
    private readonly _profesorServicio: Profesor,
    private readonly router: Router, private readonly parametros: ActivatedRoute,
    private readonly _cdr: ChangeDetectorRef
  ) {
    this.frmAsignaciones = fb.group({
      profesor_id: ['', Validators.required],
      grado: ['', Validators.required],
      materia: ['', Validators.required]
    })
  }

  ngOnInit(): void {
    this.cargarProfesores()

    this.id = Number(this.parametros.snapshot.paramMap.get('id'))
    if (this.id <= 0) {
      return
    }
    this._asignacionServicio.uno(this.id).subscribe({
      next: asignacion => {
        if (asignacion) {
          this.frmAsignaciones.patchValue({
            profesor_id: asignacion.profesor_id,
            grado: asignacion.grado,
            materia: asignacion.materia
          })
          this._cdr.detectChanges()
        }
      },
      error: error => {
        console.log(error)
        Swal.fire({
          title: 'Error',
          text: 'Ocurrio un error al cargar la informacion.',
          icon: 'error'
        })
      }
    })
  }

  cargarProfesores() {
    this._profesorServicio.todos().subscribe({
      next: profesores => {
        this.listaProfesores = profesores
        this._cdr.detectChanges()
      },
      error: error => {
        console.log(error)
        Swal.fire({
          title: 'Error',
          text: 'No se pudo cargar la lista de profesores.',
          icon: 'error'
        })
      }
    })
  }

  grabar() {
    if (this.frmAsignaciones.invalid) {
      this.frmAsignaciones.markAllAsTouched()
      return
    }
    const asignacion: IAsignacion = this.frmAsignaciones.value
    asignacion.asignacion_id = this.id || undefined

    const operacion = this.id > 0
      ? this._asignacionServicio.editar(asignacion)
      : this._asignacionServicio.insertar(asignacion)

    operacion.subscribe(
      {
        next: () => {
          Swal.fire({
            title: 'Guardada',
            text: this.id > 0 ? 'La asignación se actualizo con exito.' : 'La asignación se guardo con exito.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
          }).then(() => {
            this.frmAsignaciones.reset();
            this.router.navigate(['/asignaciones'])
          })
        },
        error: error => {
          console.log(error)
          Swal.fire({
            title: 'Error',
            text: 'Ocurrio un error al guardar.',
            icon: 'error'
          })
        }
      }
    );
  }


}
