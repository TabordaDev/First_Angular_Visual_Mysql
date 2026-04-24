import { Component, signal, OnInit } from '@angular/core';
import { RouterOutlet } from '@angular/router';

import { Personaservice } from './services/personaservice';
import { Personas } from './interfaces/personas';
import {CommonModule} from '@angular/common';

import { FormsModule } from '@angular/forms';

@Component({
  selector: 'app-root',
  imports: [RouterOutlet, CommonModule, FormsModule],
  templateUrl: './app.html',
  styleUrl: './app.css'
})
export class App implements OnInit {
  protected readonly title = signal('httpp4');

  personas:Personas[]=[];

  nuevaPersona={
    nombre: '',
    apellido: '',
    email: '',
    telefono: ''
  };
  constructor(private personaService: Personaservice){}

  ngOnInit() {
    this.personaService.getPersonas().subscribe(data =>{
      this.personas=data;
      console.log(this.personas);
    });
  }


agregarPersona(){
    this.personaService.insertPersona(this.nuevaPersona).subscribe({
      next: (res)=>{
        this.nuevaPersona={
          nombre: '',
          apellido: '',
          email: '',
          telefono: ''
        };
        this.ngOnInit();
        alert("Usuario insertado correctamente");
      },
      error: (err)=>{
        console.log(err);
        alert('Error al guardar');
      }
    });
  }
}