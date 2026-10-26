# Step 5 enquiry form - 24 October 2026

Implemented four visible fields: name, Kenyan phone, optional email and message.
Service ids prefill an editable message; ordinary visits start empty.
POST values always take precedence over any service query parameter.
Limits: name 100, phone 32, email 254 and message 2,000 characters.

Both client and server validate. Phone values normalise to +254 for processing; displayed
values stay unchanged after failures. Errors use labels, aria-describedby, aria-invalid
and a focusable notice. JavaScript prevents concurrent clicks, aborts after 20 seconds
and re-enables retry. Browser history restoration resets the pending state.
HTML POST works without JavaScript and retains submitted fields.

The form includes hidden CSRF and submission tokens backed by a private PHP session.
Tokens expire after 30 minutes. No enquiry details are written to session storage.
Expired/missing tokens return 403 with retained values and current tokens.
Field validation returns 422. Valid requests currently return 503 with truthful failure.
There is deliberately no accepted/success path until Step 6 implements mail delivery.
Server-side acceptance deduplication, honeypot and rate limiting belong to Step 6.

WhatsApp draft uses the current name and message. Without JavaScript, a failed HTML POST
refreshes that draft. Customer must tap Send in WhatsApp.

Verification:
- PHP syntax and JavaScript syntax passed.
- 27 foundation, 21 content and 47 enquiry assertions passed.
- 36 real Apache HTTP checks passed, including private files, HTML/JSON failures,
  values retained, retry tokens, optional email, service prefill and method restrictions.
- Browser interaction/viewport tests unavailable in this session. Recheck keyboard focus,
  pending state, mobile keyboard clearance and no-JS behaviour in a browser before launch.
