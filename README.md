# Appointment Booking System (Laravel API)

## Overview

This project is a RESTful API built with Laravel 12 that allows patients to book appointments with doctors based on their availability.

The system provides the following capabilities:

- Doctors can define their availability schedules
- Patients can view available slots and book appointments
- Double booking is prevented
- Appointments can be cancelled or rescheduled
- Notifications are stored and email notifications are queued

The system is designed to handle high booking volume (10,000+ bookings per day) while maintaining data consistency.

## Technology Stack

- **Framework:** Laravel 12
- **Language:** PHP 8.2+
- **Database:** MySQL
- **Queue System:** Laravel Queues (Database Driver)
- **API Format:** JSON REST APIs
- **Frontend:** Blade Templates with Tailwind CSS

## Admin Panel

The system includes a web-based admin panel for managing the appointment system:

### Admin Features

- **Dashboard:** Overview of appointments, doctors, and patients
- **Doctor Management:** Add, edit, and manage doctor profiles and availability
- **Patient Management:** View and manage patient records
- **Appointment Management:** View all appointments

### Admin Access

- Access the admin panel by logging in at the home page (`/`)
- Admin, doctors, patients, and availabilities are seeded.
- Default admin credentials are available on the login page using the auto-fill option.

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/doctor/availability | Create doctor availability |
| GET | /api/doctor/{doctor_id}/slots | Get available slots |
| POST | /api/appointments/book | Book appointment |
| POST | /api/appointments/cancel/{id} | Cancel appointment |
| POST | /api/appointments/reschedule/{id} | Reschedule appointment |

## System Features

### 1. Doctor Availability

Doctors can define their available time slots via the following API.

**API**

```
POST /api/doctor/availability
```

**Payload**

```json
{
 "doctor_id": 1,
 "date": "2026-03-30",
 "start_time": "09:00",
 "end_time": "16:00",
 "slot_duration": 30
}
```

**Example Response**

```json
{
  "availability": {
    "doctor_id": 1,
    "date": "2026-03-30",
    "start_time": "09:00",
    "end_time": "16:00",
    "slot_duration": 30,
    "updated_at": "2026-03-08T08:54:41.000000Z",
    "created_at": "2026-03-08T08:54:41.000000Z",
    "id": 51
  },
  "generated_slots": [
    {
      "start_time": "09:00:00",
      "end_time": "09:30:00"
    },
    {
      "start_time": "09:30:00",
      "end_time": "10:00:00"
    },
    {
      "start_time": "10:00:00",
      "end_time": "10:30:00"
    },
    {
      "start_time": "10:30:00",
      "end_time": "11:00:00"
    },
    {
      "start_time": "11:00:00",
      "end_time": "11:30:00"
    },
    {
      "start_time": "11:30:00",
      "end_time": "12:00:00"
    },
    {
      "start_time": "12:00:00",
      "end_time": "12:30:00"
    },
    {
      "start_time": "12:30:00",
      "end_time": "13:00:00"
    },
    {
      "start_time": "13:00:00",
      "end_time": "13:30:00"
    },
    {
      "start_time": "13:30:00",
      "end_time": "14:00:00"
    },
    {
      "start_time": "14:00:00",
      "end_time": "14:30:00"
    },
    {
      "start_time": "14:30:00",
      "end_time": "15:00:00"
    },
    {
      "start_time": "15:00:00",
      "end_time": "15:30:00"
    },
    {
      "start_time": "15:30:00",
      "end_time": "16:00:00"
    }
  ]
}
```

### 2. View Available Slots

Patients can fetch available slots for a doctor.

**API**

```
GET /api/doctor/{doctor_id}/slots?date=2026-03-10
```

**Example Response:**

```json
{
  "doctor_id": 1,
  "date": "2026-03-10",
  "available_slots": [
    {
      "start_time": "11:00:00",
      "end_time": "11:30:00"
    },
    {
      "start_time": "11:30:00",
      "end_time": "12:00:00"
    }
  ]
}
```

Booked slots are automatically excluded.

### 3. Book Appointment

Patients can book an appointment with a doctor.

**API**

```
POST /api/appointments/book
```

**Payload**

```json
{
  "doctor_id": 1,
  "patient_id": 2,
  "appointment_date": "2026-03-10",
  "start_time": "09:30:00",
  "end_time": "10:00:00"
}
```

**Example Response**

```json
{
  "booking_reference": "e0daae15-84c8-4e61-95e1-66e4389cdf5d"
}
```

Each booking generates a unique reference number.

### 4. Prevent Double Booking

The system prevents duplicate bookings using:

1. **Database Unique Constraint**
   - `doctor_id + appointment_date + start_time + status`
2. **Database Transactions**
   - `DB::transaction()`
3. **Row Locking**
   - `SELECT ... FOR UPDATE`

This ensures simultaneous booking requests cannot create duplicate appointments.

### 5. Cancel Appointment

Patients can cancel an appointment.

**API**

```
POST /api/appointments/cancel/{appointment_id}
```

**Payload**

```json
{
  "reason": "Not available"
}
```

Cancelled slots become available again for booking.

### 6. Reschedule Appointment

Patients can reschedule appointments.

**API**

```
POST /api/appointments/reschedule/{appointment_id}
```

**Payload**

```json
{
   "date": "2026-03-12",
    "start_time": "11:30:00",
    "end_time": "12:00:00"
}
```

**Rules:**

- Old slot becomes available
- New slot must be valid and unbooked
- Past slots cannot be booked

### 7. Notifications

After a successful booking:

- A notification record is stored
- An email notification is queued

**Queue Job**

- `SendAppointmentNotification`

**Run queue worker:**

```bash
php artisan queue:work
```

Email sending can be simulated using log driver.

## Database Structure

**Main tables:**

- `doctors`
- `patients`
- `doctor_availabilities`
- `appointments`
- `notifications`

**appointments table**

| column | description |
|--------|-------------|
| id | appointment id |
| doctor_id | doctor |
| patient_id | patient |
| appointment_date | appointment date |
| start_time | appointment start time |
| end_time | appointment end time |
| reference_number | booking reference |
| status | booked / cancelled |
| cancellation_reason | reason |

## Setup Instructions

1. **Clone repository**
   ```bash
   git clone <repo-url>
   cd appointment
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   ```
   Update database config and SMTP settings for email notifications.

4. **Generate key**
   ```bash
   php artisan key:generate
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Seed database**
   ```bash
   php artisan db:seed
   ```

7. **Run server**
   ```bash
   php artisan serve
   ```

8. **Run queue worker**
   ```bash
   php artisan queue:work
   ```

## Edge Cases Handled

### Duplicate Booking

Handled using:

- unique database constraint
- transaction locks

### Booking Past Time Slots

Validation prevents booking slots where:

- `appointment_date < today`
- `start_time < current time` (for today's date)

### Invalid Reschedule

Checks include:

- slot availability
- doctor availability
- valid time range

### Concurrent Booking Requests

Handled using:

- DB transactions + row locking

This ensures only one request can book a slot at a time.

## Performance Considerations

System is designed for:

- 200 doctors
- 10,000 bookings per day

**Optimizations used:**

### Database Indexing

Indexes on:

- `doctor_id`
- `appointment_date`
- `start_time`
- `reference_number`

### Efficient Slot Calculation

Slots are calculated dynamically instead of storing every slot in database.

This reduces database size and improves performance.

### Queue Based Notifications

Email notifications are processed asynchronously using queues to prevent API delays.

## Scaling Strategy

To scale the system for high traffic:

### 1. Queue Workers

Multiple queue workers process notification jobs.

```bash
php artisan queue:work --tries=3
```

Workers can run on separate servers.

### 2. Rate Limiting

API rate limiting can prevent abuse.

**Example:**

- Throttle middleware

## Optional Enhancements (Future Improvements)

- API rate limiting
- Event & Listener based notification system
- API authentication (Sanctum / Passport)

### Dynamic Slot Generation

Slots are generated dynamically from doctor availability instead of storing each slot in database.

**Advantages:**

- reduces storage
- easier schedule updates
- better performance

### Queue Based Notifications

Notification sending is moved to queues to keep API responses fast.

### Transaction Based Booking

Booking logic uses database transactions to guarantee data integrity.

## License

This project is licensed under the MIT License.