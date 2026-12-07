-- One-click attendance clock.
--
-- Events gain a real start/end window so a punch can resolve which event is
-- happening right now; an event without a window stays an all-day event.
-- A punch that covers simultaneous events records every selected event, so the
-- request and the resulting attendance record carry both the joined label and
-- the exact event identifiers. The label column is widened because a combined
-- label ("Event A + Event B") is longer than a single event name.

ALTER TABLE duty_events
    ADD COLUMN IF NOT EXISTS start_time TIME NULL AFTER event_date,
    ADD COLUMN IF NOT EXISTS end_time TIME NULL AFTER start_time;

ALTER TABLE attendance_entry_requests
    MODIFY COLUMN event_name VARCHAR(500) NOT NULL,
    MODIFY COLUMN venue VARCHAR(500) NOT NULL,
    ADD COLUMN IF NOT EXISTS event_ids VARCHAR(255) NULL AFTER event_name;

ALTER TABLE attendance_records
    MODIFY COLUMN event_name VARCHAR(500) NOT NULL,
    MODIFY COLUMN venue VARCHAR(500) NOT NULL,
    ADD COLUMN IF NOT EXISTS event_ids VARCHAR(255) NULL AFTER event_name;
