import { Injectable } from '@angular/core';

import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { Personas } from '../interfaces/personas';

@Injectable({
  providedIn: 'root',
})
export class Personaservice {
  private url = 'http://localhost/pro/select.php';
  private urlInsert= 'http://localhost/pro/insert.php';

  constructor(private http: HttpClient) {}

  getPersonas(): Observable<Personas[]> {
    return this.http.get<Personas[]>(this.url);
  }

  insertPersona(persona:any):Observable<any>{
    return this.http.get(this.urlInsert,{params: persona});
  }
}
