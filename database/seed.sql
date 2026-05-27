-- Seed demo data matching the PHP arrays

INSERT OR REPLACE INTO destinations (id, name, price, description) VALUES (1, 'Paris Escape', 299.00, '4-day city break in Paris including guided museum tour.');
INSERT OR REPLACE INTO destinations (id, name, price, description) VALUES (2, 'Tropical Beach Resort', 499.00, '7 nights at an all-inclusive beach resort with water activities.');
INSERT OR REPLACE INTO destinations (id, name, price, description) VALUES (3, 'Mountain Retreat', 199.00, '3 nights cabin stay with hiking and local cuisine experiences.');
INSERT OR REPLACE INTO destinations (id, name, price, description) VALUES (4, 'Safari Adventure', 1299.00, '5 days guided safari with lodging and park fees included.');

INSERT OR REPLACE INTO hotels (id, name, price, description) VALUES (101, 'Seaside Resort Hotel', 120.00, 'Ocean-view room with breakfast included.');
INSERT OR REPLACE INTO hotels (id, name, price, description) VALUES (102, 'Mountain Lodge', 95.00, 'Cozy lodge with complimentary guided hikes.');
INSERT OR REPLACE INTO hotels (id, name, price, description) VALUES (103, 'City Center Inn', 85.00, 'Comfortable rooms, walking distance to attractions.');

INSERT OR REPLACE INTO flights (id, name, price, description) VALUES (201, 'Roundtrip: NYC -> Paris', 450.00, 'Economy fare, 1 stop, 10h total.');
INSERT OR REPLACE INTO flights (id, name, price, description) VALUES (202, 'Roundtrip: LAX -> Tokyo', 650.00, 'Economy fare, non-stop option available.');
INSERT OR REPLACE INTO flights (id, name, price, description) VALUES (203, 'Roundtrip: London -> Nairobi', 870.00, 'Includes park entry baggage allowance details.');
