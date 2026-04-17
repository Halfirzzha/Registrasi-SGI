--
-- PostgreSQL database dump
--

\restrict HuhczypYZu4ctxBxTKM8xLlHQ41FgD3C5Lz6w5albFUSoyC3zXYXxkH5tA6dp5C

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

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: master_vendors; Type: TABLE; Schema: public; Owner: portalpro
--

CREATE TABLE public.master_vendors (
    id bigint NOT NULL,
    code character varying(64) NOT NULL,
    vendor_name character varying(160) NOT NULL,
    vendor_status character varying(20) NOT NULL,
    registration_source character varying(20) NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.master_vendors OWNER TO portalpro;

--
-- Name: master_vendors_id_seq; Type: SEQUENCE; Schema: public; Owner: portalpro
--

CREATE SEQUENCE public.master_vendors_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.master_vendors_id_seq OWNER TO portalpro;

--
-- Name: master_vendors_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: portalpro
--

ALTER SEQUENCE public.master_vendors_id_seq OWNED BY public.master_vendors.id;


--
-- Name: master_vendors id; Type: DEFAULT; Schema: public; Owner: portalpro
--

ALTER TABLE ONLY public.master_vendors ALTER COLUMN id SET DEFAULT nextval('public.master_vendors_id_seq'::regclass);


--
-- Name: master_vendors master_vendors_code_unique; Type: CONSTRAINT; Schema: public; Owner: portalpro
--

ALTER TABLE ONLY public.master_vendors
    ADD CONSTRAINT master_vendors_code_unique UNIQUE (code);


--
-- Name: master_vendors master_vendors_pkey; Type: CONSTRAINT; Schema: public; Owner: portalpro
--

ALTER TABLE ONLY public.master_vendors
    ADD CONSTRAINT master_vendors_pkey PRIMARY KEY (id);


--
-- PostgreSQL database dump complete
--

\unrestrict HuhczypYZu4ctxBxTKM8xLlHQ41FgD3C5Lz6w5albFUSoyC3zXYXxkH5tA6dp5C

