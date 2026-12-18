import { ChangeDetectorRef, Component, OnInit } from '@angular/core';
import { FormBuilder, FormGroup, ReactiveFormsModule, Validators } from '@angular/forms';
import { ActivatedRoute, Router, RouterLink } from '@angular/router';
import Swal from 'sweetalert2';
import { IEstudiante } from '../../../interfases/iestudiante';
import { GRADOS } from '../../../interfases/catalogos';
import { Estudiante } from '../../../services/estudiante';

@Component({
  imports: [ReactiveFormsModule, RouterLink],
  selector: 'app-nuevo-estudiante',
  styleUrl: './nuevo-estudiante.css',
  templateUrl: './nuevo-estudiante.html',
})
export class NuevoEstudiante implements OnInit {

  frmEstudiantes: FormGroup;
  id: number = 0;
  grados: string[] = GRADOS;

  constructor(private fb: FormBuilder, private readonly _estudianteServicio: Estudiante,
    private readonly router: Router, private readonly parametros: ActivatedRoute,
    private readonly _cdr: ChangeDetectorRef
  ) {
    this.frmEstudiantes = fb.group({
      nombre: ['', Validators.required],
      apellido: ['', Validators.required],
      fecha_nacimiento: ['', Validators.required],
      grado: ['', Validators.required]
    })
  }

  ngOnInit(): void {
    this.id = Number(this.parametros.snapshot.paramMap.get('id'))
    if (this.id <= 0) {
      return
    }
    this._estudianteServicio.uno(this.id).subscribe({
      next: estudiante => {
        if (estudiante) {
          this.frmEstudiantes.patchValue(estudiante)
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

  grabar() {
    if (this.frmEstudiantes.invalid) {
      this.frmEstudiantes.markAllAsTouched()
      return
    }
    const estudiante: IEstudiante = this.frmEstudiantes.value
    estudiante.estudiante_id = this.id || undefined

    const operacion = this.id > 0
      ? this._estudianteServicio.editar(estudiante)
      : this._estudianteServicio.insertar(estudiante)

    operacion.subscribe(
      {
        next: () => {
          Swal.fire({
            title: 'Guardado',
            text: this.id > 0 ? 'El estudiante se actualizo con exito.' : 'El estudiante se guardo con exito.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
          }).then(() => {
            this.frmEstudiantes.reset();
            this.router.navigate(['/estudiantes'])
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
