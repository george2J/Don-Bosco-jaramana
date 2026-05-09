# System Design

## 📊 Tables (MVP)

### users
- id
- name
- email
- password
- role
- created_at
- updated_at

### courses
- id
- name
- description
- start_date
- capacity
- status
- created_at
- updated_at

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
- created_at
- updated_at

### interview_questions
- id
- course_id
- question
- type
- created_at

### interviews
- id
- application_id
- interviewer_id
- scheduled_at
- status
- notes
- created_at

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
