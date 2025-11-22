import { Component, OnInit } from '@angular/core';
import { FormBuilder, ReactiveFormsModule, FormGroup } from '@angular/forms';
import { CommonModule } from '@angular/common';
import { ApiService } from '../../services/api';

@Component({
  selector: 'app-teams',
  standalone: true,
  imports: [CommonModule, ReactiveFormsModule],
  templateUrl: './teams.html',
  styleUrls: ['./teams.scss']
})
export class TeamsComponent implements OnInit {
  form: FormGroup;
  teams: any[] = [];

  constructor(private fb: FormBuilder, private api: ApiService) {
    this.form = this.fb.group({
      name: ['']
    });
  }

  ngOnInit() {
    this.loadTeams();
  }

  loadTeams() {
    this.api.getTeams().subscribe((res) => (this.teams = res));
  }

  addTeam() {
    if (!this.form.value.name.trim()) return;
    this.api.createTeam(this.form.value).subscribe(() => {
      this.form.reset();
      this.loadTeams();
    });
  }
}
