# System Design

## 📊 Tables (MVP)

### users
- id
- name
- email
- password
- role

### courses
- id
- name
- description
- start_date
- capacity
- status

### course_applications
- id
- course_id
- full_name
- phone
- age
- email
- city
- education
- experience
- reason
- availability
- notes
- status

### interview_questions
- id
- course_id
- question
- type

### interviews
- id
- application_id
- interviewer_id
- date
- status
- notes

### interview_answers
- id
- interview_id
- question_id
- answer
- score

### admission_decisions
- id
- application_id
- decision
- reason
- notes
- decided_at

---

## 🔗 Relationships

- Course → hasMany Applications
- Application → belongsTo Course
- Application → hasMany Interviews
- Interview → hasMany Answers
- Course → hasMany Interview Questions