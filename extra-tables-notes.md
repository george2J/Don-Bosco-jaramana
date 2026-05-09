# 🧾 ملاحظة حول الجداول الإضافية

حسب وثيقة المشروع يوجد 3 جداول إضافية:

- application_field_answers
- course_registration_fields
- activity_logs

---

# 📌 حسب تعليمات الأستاذ (تبسيط MVP)

## المرحلة الأولى (MVP)

❌ لا يتم استخدام هذه الجداول في البداية

✔ يتم اعتماد:
- course_applications (حقول ثابتة فقط)
- interview_questions (ديناميكية فقط)

---

# 📅 متى نضيف الجداول الإضافية؟

## بعد الانتهاء من MVP (بعد اليوم 18)

يمكن إضافة:

---

## 1. course_registration_fields
📌 الاستخدام:
- إذا أردنا جعل نموذج التسجيل ديناميكي لكل دورة

📌 الربط:
- course_id → courses

📌 الاستخدام يكون:
- توليد حقول التسجيل بدل الثابتة

---

## 2. application_field_answers
📌 الاستخدام:
- تخزين إجابات الحقول الديناميكية

📌 الربط:
- application_id → course_applications
- field_id → course_registration_fields

---

## 3. activity_logs
📌 الاستخدام:
- تتبع تغييرات النظام (status changes / decisions)

📌 الربط:
- user_id → users
- application_id → course_applications (اختياري)

---

# ⚠️ مهم جداً

- هذه الجداول ليست جزء من MVP
- لا يتم استخدامها إلا إذا طُلب توسيع النظام لاحقاً
- MVP يعتمد فقط على:
  - course_applications (ثابت)
  - interview_questions (ديناميكي)