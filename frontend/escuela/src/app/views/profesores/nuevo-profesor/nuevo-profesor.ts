import { ChangeDetectorRef, Component, OnInit } from '@angular/core';
import { FormBuilder, FormGroup, ReactiveFormsModule, Validators } from '@angular/forms';
import { ActivatedRoute, Router, RouterLink } from '@angular/router';
import Swal from 'sweetalert2';
import { IProfesor } from '../../../interfases/iprofesor';
import { Profesor } from '../../../services/profesor';

@Component({
  imports: [ReactiveFormsModule, RouterLink],
  selector: 'app-nuevo-profesor',
  styleUrl: './nuevo-profesor.css',
  templateUrl: './nuevo-profesor.html',
})
export class NuevoProfesor implements OnInit {

  frmProfesores: FormGroup;
  id: number = 0;

  constructor(private fb: FormBuilder, private readonly _profesorServicio: Profesor,
    private readonly router: Router, private readonly parametros: ActivatedRoute,
    private readonly _cdr: ChangeDetectorRef
  ) {
    this.frmProfesores = fb.group({
      nombre: ['', Validators.required],
      apellido: ['', Validators.required],
      especialidad: ['', Validators.required],
      email: ['', [Validators.required, Validators.email]]
    })
  }

  ngOnInit(): void {
    this.id = Number(this.parametros.snapshot.paramMap.get('id'))
    if (this.id <= 0) {
      return
    }
    this._profesorServicio.uno(this.id).subscribe({
      next: profesor => {
        if (profesor) {
          this.frmProfesores.patchValue(profesor)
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
    if (this.frmProfesores.invalid) {
      this.frmProfesores.markAllAsTouched()
      return
    }
    const profesor: IProfesor = this.frmProfesores.value
    profesor.profesor_id = this.id || undefined

    const operacion = this.id > 0
      ? this._profesorServicio.editar(profesor)
      : this._profesorServicio.insertar(profesor)

    operacion.subscribe(
      {
        next: () => {
          Swal.fire({
            title: 'Guardado',
            text: this.id > 0 ? 'El profesor se actualizo con exito.' : 'El profesor se guardo con exito.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
          }).then(() => {
            this.frmProfesores.reset();
            this.router.navigate(['/profesores'])
          })
        },
        error: error => {
          console.log(error)
          const duplicado = error?.status === 409
          Swal.fire({
            title: 'Error',
            text: duplicado ? 'El email ya está registrado en otro profesor.' : 'Ocurrio un error al guardar.',
            icon: 'error'
          })
        }
      }
    );
  }


}
