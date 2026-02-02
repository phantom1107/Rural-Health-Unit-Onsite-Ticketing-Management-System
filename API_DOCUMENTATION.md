# Rural Health Unit Onsite Ticketing Management System - API Documentation

## Overview

The RHU Nagcarlan system exposes several REST-like API endpoints that enable queue management, authentication, document processing, and user profile management. All API endpoints are located under `/public/api/` and return JSON responses.

---

## 1. Authentication API

**Endpoint:** `/api/auth.php`

Handles user authentication and login/logout operations.

### 1.1 User Login
- **Action:** `login`
- **Method:** `POST`
- **Description:** Authenticates a user with email and password credentials. Returns user information and session token upon successful authentication.
- **Request Parameters:**
  - `email` (string, required): User's email address
  - `password` (string, required): User's password
- **Response:** 
  - `success` (boolean): Authentication status
  - `message` (string): Response message
  - `user` (object): User details including ID, name, email, and role
- **Example Request:**
  ```json
  {
    "email": "staff@rhu.com",
    "password": "password123"
  }
  ```

### 1.2 User Logout
- **Action:** `logout`
- **Method:** `POST`
- **Description:** Terminates the current user session and logs out the user.
- **Response:**
  - `success` (boolean): Logout status
  - `message` (string): Confirmation message

---

## 2. Queue Management API

**Endpoint:** `/api/queue.php`

Manages all ticket and queue-related operations including ticket registration, status updates, and queue retrieval.

### 2.1 Patient Registration / Issue Ticket
- **Action:** `register`
- **Method:** `POST`
- **Description:** Creates a new ticket for a patient entering the queue. Generates a unique ticket number and sets initial status to "waiting".
- **Request Parameters:**
  - `patient_name` (string, required): Full name of the patient
  - `age` (integer, optional): Patient's age
  - `service_type` (string, optional): Type of service required
- **Response:**
  - `success` (boolean): Operation status
  - `ticket_id` (integer): Unique ticket identifier
  - `ticket_no` (string): Human-readable ticket number
  - `created_at` (datetime): Ticket creation timestamp
- **Note:** Generates tickets in format `TKT-YYYYMMDD-XXXXX`

### 2.2 Get Today's Queue
- **Action:** `today`
- **Method:** `GET`
- **Description:** Retrieves all tickets and their statuses for the current day. Used for queue display boards and dashboard updates.
- **Response:**
  - `success` (boolean): Operation status
  - `queue` (array): List of all tickets with details including ID, ticket number, patient name, status, wait time, and timestamps
  - `total_waiting` (integer): Count of tickets with "waiting" status
  - `total_serving` (integer): Count of tickets with "serving" status
  - `total_served` (integer): Count of tickets with "served" status

### 2.3 Call Next Patient
- **Action:** `call`
- **Method:** `POST`
- **Description:** Updates a ticket status to "called" when staff calls the next patient. Records the timestamp and triggers notification. Staff must be authenticated.
- **Request Parameters:**
  - `ticket_id` (integer, required): ID of the ticket to call
  - `ticket_no` (string, required): Ticket number for verification
- **Response:**
  - `success` (boolean): Operation status
  - `message` (string): Confirmation message
  - `ticket` (object): Updated ticket details
- **Permissions:** Requires staff role (superadmin, admin, clerk, nurse, doctor)

### 2.4 Begin Serving Patient
- **Action:** `serve`
- **Method:** `POST`
- **Description:** Updates ticket status to "serving" when staff begins attending to the patient. Records the service start timestamp.
- **Request Parameters:**
  - `ticket_id` (integer, required): ID of the ticket
  - `ticket_no` (string, required): Ticket number for verification
- **Response:**
  - `success` (boolean): Operation status
  - `ticket` (object): Updated ticket with service start timestamp

### 2.5 Mark Patient as Served / Finish Service
- **Action:** `finish`
- **Method:** `POST`
- **Description:** Updates ticket status to "served" when service is complete. Freezes the wait time counter (capped at 45 minutes max). Records the service completion timestamp.
- **Request Parameters:**
  - `ticket_id` (integer, required): ID of the ticket
  - `ticket_no` (string, required): Ticket number for verification
- **Response:**
  - `success` (boolean): Operation status
  - `ticket` (object): Updated ticket with completion timestamp
- **Note:** Wait time is automatically frozen at 45+ minutes for display purposes

### 2.6 Requeue Patient
- **Action:** `requeue`
- **Method:** `POST`
- **Description:** Returns a patient to the waiting queue (status reverts to "waiting") if they need additional services or if service was interrupted. Resets the wait time counter.
- **Request Parameters:**
  - `ticket_id` (integer, required): ID of the ticket
  - `ticket_no` (string, required): Ticket number for verification
- **Response:**
  - `success` (boolean): Operation status
  - `ticket` (object): Updated ticket with reset timestamps

### 2.7 Cancel Ticket
- **Action:** `cancel`
- **Method:** `POST`
- **Description:** Cancels a ticket and removes the patient from the queue. Status changes to "cancelled" and timestamps are recorded.
- **Request Parameters:**
  - `ticket_id` (integer, required): ID of the ticket
  - `ticket_no` (string, required): Ticket number for verification
- **Response:**
  - `success` (boolean): Operation status
  - `ticket` (object): Updated ticket with cancellation timestamp

### 2.8 Bulk Queue Update
- **Action:** `bulk`
- **Method:** `POST`
- **Description:** Processes multiple ticket status changes in a single request. Useful for batch operations and syncing display boards.
- **Request Parameters:**
  - `updates` (array, required): Array of ticket updates, each containing:
    - `ticket_id` (integer): Ticket ID
    - `action` (string): Action to perform (served, requeue, cancel)
- **Response:**
  - `success` (boolean): Overall operation status
  - `results` (array): Results for each ticket update

### 2.9 Search Tickets
- **Action:** `search`
- **Method:** `GET`
- **Description:** Searches for tickets by ticket number, patient name, or other criteria. Case-insensitive search.
- **Request Parameters:**
  - `query` (string, required): Search term (ticket number or patient name)
- **Response:**
  - `success` (boolean): Operation status
  - `results` (array): Array of matching tickets
  - `count` (integer): Number of results found

---

## 3. Document Scanning & OCR API

**Endpoint:** `/api/documents.php`

Handles document upload, processing, and text extraction using OCR technology.

### 3.1 Upload and Process Document
- **Action:** `upload`
- **Method:** `POST`
- **Description:** Accepts document files (images, PDFs, Word documents) and performs Optical Character Recognition (OCR) using Tesseract OCR engine. Extracts and returns text content from documents.
- **OCR Engine:** Tesseract OCR - Advanced open-source text recognition
- **Supported File Types:**
  - Images: PNG, JPG, JPEG, GIF
  - PDF Documents: PDF
  - Office Documents: DOCX (Word)
- **Request Parameters:**
  - `file` (file, required): Document file to upload
- **Response:**
  - `success` (boolean): Operation status
  - `message` (string): Processing status message
  - `extracted_text` (string): Text extracted from the document using OCR
  - `file_name` (string): Original filename
  - `file_type` (string): Type of file processed
  - `processing_time` (float): Time taken for OCR processing in seconds
- **Permissions:** Requires staff role (superadmin, admin, clerk, nurse, doctor)
- **Processing Details:**
  - Validates file format and size before processing
  - Removes excessive whitespace and normalizes text
  - Formats output into readable paragraphs
  - Handles multiple file types automatically
  - Returns formatted, human-readable text

### 3.2 Processing Workflow
1. **File Validation:** Checks file type and size limits
2. **Format Detection:** Determines file type (image/PDF/Word)
3. **Text Extraction:** 
   - For images/PDFs: Uses Tesseract OCR
   - For Word documents: Extracts text directly from DOCX format
4. **Text Formatting:** Cleans and formats extracted text into paragraphs
5. **Response:** Returns extracted text to client

---

## 4. User Profile API

**Endpoint:** `/api/profile.php`

Manages user profile information and account settings.

### 4.1 Update User Profile
- **Action:** `update`
- **Method:** `POST`
- **Description:** Updates the authenticated user's profile information including name, email, and other personal details.
- **Request Parameters:**
  - `name` (string, optional): User's full name
  - `email` (string, optional): User's email address
  - `phone` (string, optional): Phone number
  - Other profile fields as needed
- **Response:**
  - `success` (boolean): Update status
  - `message` (string): Confirmation or error message
  - `user` (object): Updated user information
- **Permissions:** User can only update their own profile

### 4.2 Change Password
- **Action:** `change_password`
- **Method:** `POST`
- **Description:** Allows authenticated user to change their account password. Requires verification of current password.
- **Request Parameters:**
  - `current_password` (string, required): User's current password for verification
  - `new_password` (string, required): New password to set
  - `confirm_password` (string, required): Confirmation of new password
- **Response:**
  - `success` (boolean): Operation status
  - `message` (string): Confirmation or error message
- **Security:** Password change requires current password verification to prevent unauthorized changes

---

## 5. Testing API

**Endpoint:** `/api/test.php`

Development and testing endpoint for verifying API functionality.

### 5.1 API Health Check
- **Description:** Tests basic API connectivity and system functionality
- **Method:** `GET`
- **Response:** Basic test information including system status

---

## API Response Format

All API endpoints return responses in JSON format with the following structure:

```json
{
  "success": true|false,
  "message": "Response message",
  "data": { /* endpoint-specific data */ }
}
```

---

## Authentication & Authorization

### Session-Based Authentication
- Users must authenticate via the `/api/auth.php?action=login` endpoint
- Session is maintained server-side for API requests
- All staff endpoints require valid session and appropriate user role

### Role-Based Access Control (RBAC)
- **Public Access:** Queue status retrieval
- **Staff Access (requires login):** Queue management, patient calling, ticket operations
  - Roles: superadmin, admin, clerk, nurse, doctor
- **Admin Access:** Document scanning, user account management
  - Roles: superadmin, admin

---

## CORS & Headers

All API endpoints support Cross-Origin Resource Sharing (CORS) for external integration:
- **Allowed Origins:** All (*)
- **Allowed Methods:** POST, GET, PUT, DELETE, OPTIONS
- **Allowed Headers:** Content-Type
- **Response Format:** application/json

---

## Integration Examples

### Example 1: Call Next Patient
```javascript
fetch('/RHU%20SYSTEM/api/queue.php?action=call', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    ticket_id: 5,
    ticket_no: 'TKT-20241205-00005'
  })
})
.then(response => response.json())
.then(data => console.log(data));
```

### Example 2: Get Today's Queue
```javascript
fetch('/RHU%20SYSTEM/api/queue.php?action=today')
  .then(response => response.json())
  .then(data => {
    console.log('Total Waiting:', data.total_waiting);
    console.log('Queue:', data.queue);
  });
```

### Example 3: Upload Document for OCR
```javascript
const formData = new FormData();
formData.append('file', fileInput.files[0]);

fetch('/RHU%20SYSTEM/api/documents.php?action=upload', {
  method: 'POST',
  body: formData
})
.then(response => response.json())
.then(data => console.log('Extracted Text:', data.extracted_text));
```

---

## Error Handling

Common HTTP Status Codes:
- `200` - Success
- `400` - Bad Request (missing required parameters)
- `401` - Unauthorized (not authenticated)
- `403` - Forbidden (insufficient permissions)
- `404` - Not Found
- `500` - Server Error

---

## Version History

- **v1.0** (December 2024) - Initial API documentation
  - Authentication system
  - Queue management endpoints
  - Document scanning with Tesseract OCR
  - User profile management
