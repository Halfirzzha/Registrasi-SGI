--
-- PostgreSQL database dump
--

\restrict vMFyXcRMiph0MmFNYNgKQJcK8m3n1F3L2iZTgU12VhWqTUkknbF9sIoKQD5Ojep

-- Dumped from database version 16.13
-- Dumped by pg_dump version 16.13

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Data for Name: master_vendors; Type: TABLE DATA; Schema: public; Owner: portalpro
--

INSERT INTO public.master_vendors (id, code, vendor_name, vendor_status, registration_source, deleted_at, created_at, updated_at) VALUES (1, 'SGI - VND 01 - ABC', 'PT Vendor Uji', 'pending', 'public_form', '2026-04-17 12:38:36', '2026-04-16 12:36:21', '2026-04-17 12:38:36');


--
-- Name: master_vendors_id_seq; Type: SEQUENCE SET; Schema: public; Owner: portalpro
--

SELECT pg_catalog.setval('public.master_vendors_id_seq', 1, true);


--
-- PostgreSQL database dump complete
--

\unrestrict vMFyXcRMiph0MmFNYNgKQJcK8m3n1F3L2iZTgU12VhWqTUkknbF9sIoKQD5Ojep

