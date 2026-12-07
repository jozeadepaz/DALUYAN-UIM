Republic of the Philippines

**BATANGAS STATE UNIVERSITY**
The National Engineering University
ARASOF-Nasugbu Campus
R. Martinez St., Brgy. Bucana, Nasugbu, Batangas, Philippines 4231
Tel Nos.: (+63 43) 416-0350 local 207
E-mail Address: cics.nasugbu@g.batstate-u.edu.ph | Website Address: http://www.batstate-u.edu.ph

<br><br>

# Web-Based Supreme Student Council Unified Internal Mechanism (SSC-UIM) with Document Tracking, Duty Attendance, Leave, and Fund Request Analytics

<br><br>

**Submitted by:**

[PROJECT LEADER NAME] – Project Leader
[MEMBER 2 NAME] – Member
[MEMBER 3 NAME] – Member

<br><br>

**[COURSE CODE] – [COURSE TITLE]**
**[INSTRUCTOR NAME]**

<br><br>

2026

<div style="page-break-after: always;"></div>

## CERTIFICATE OF ORIGINALITY

We, the undersigned project proponents, hereby certify that the SAD Final Documentation entitled "Web-Based Supreme Student Council Unified Internal Mechanism (SSC-UIM) with Document Tracking, Duty Attendance, Leave, and Fund Request Analytics" is our own original work, prepared for [COURSE CODE] – [COURSE TITLE] at Batangas State University – The National Engineering University, ARASOF-Nasugbu Campus.

All information regarding the existing processes of the Supreme Student Council (SSC) – ARASOF-Nasugbu was gathered through interviews conducted with the Council's adviser, officers, and committee members. The analyses, diagrams, requirements, and system designs presented in this document were prepared by us. Ideas, data, and statements obtained from other sources have been properly acknowledged through in-text citations and listed in the References section. Supporting documents are provided in Appendices A, B, and D.

We further certify that this document has not been submitted, in whole or in part, to any other course or institution for academic credit, and that we take full responsibility for its contents.

Signed this ____ day of December 2026 at Nasugbu, Batangas.

<br>

______________________________
[MEMBER 2 NAME] – Member

______________________________
[PROJECT LEADER NAME] – Project Leader

______________________________
[MEMBER 3 NAME] – Member

<div style="page-break-after: always;"></div>

## ABSTRACT

The Supreme Student Council (SSC) of Batangas State University ARASOF-Nasugbu Campus manages four recurring internal processes: documenting transactions through Document Tracking Numbers (DTN), monitoring officer attendance at events and duty assignments, recording leaves of absence, and reviewing fund requests. Before this study, these processes were spread across paper forms, Microsoft Word templates, shared spreadsheets, group chats, and email threads. As a result, DTNs could be issued twice or count as missing, attendance from events lived in sign-in sheets that had to be retyped, leaves were filed through personal messages, and fund requests reached the Finance Committee as printed resolutions whose figures were re-added by hand. The Council had no single record of who requested what, when it was decided, and by whom.

This study presents the system analysis and design of the Web-Based Supreme Student Council Unified Internal Mechanism (SSC-UIM), called DALUYAN, which was developed to address these problems. The study used interviews with the Council adviser, officers, and committee members to describe the existing system, which was analyzed with a fishbone diagram, context diagram, Diagram 0, and flow chart. The proposed system was designed using an entity relationship diagram, context diagram, Diagram 0, flow chart, use case diagram, HIPO chart, and system architecture, and it was developed following a ten-week schedule.

DALUYAN is built with HTML5, CSS3, JavaScript, and a custom design system for the front end, CodeIgniter 4 with PHP 8 for the application server, MySQL for the database, and Apache over HTTPS for hosting. Access is governed by six user roles and twenty-two permissions evaluated against the officer's committee assignments, so an officer sees only the requests filed under the committees they belong to unless their office carries council-wide oversight. The system provides a public directory of the adviser, higher executives, and ten committees; a member workspace for DTN requests, event duty attendance, leave filing, and weekly attendance reports; and an executive workspace for DTN release, attendance approval, leave review, fund request review, event scheduling, records, and the archive. Excel workbooks can be imported in bulk, and every decision records the reviewing officer, the timestamp, and the remarks.

The study concludes that consolidating document tracking, attendance, leave, and fund request review into one permission-aware web platform removes the duplicate entry and manual tallying that the existing process depended on, and that it gives the Council a defensible record of every request and decision it makes.

**Keywords:** internal mechanism, document tracking number, duty attendance, leave of absence, fund request, records management, CodeIgniter 4, role-based access control, MySQL

<div style="page-break-after: always;"></div>

## TABLE OF CONTENTS

**1. INTRODUCTION**
&nbsp;&nbsp;1.1 Background of the Study
&nbsp;&nbsp;1.2 Intended Audiences

**2. SYSTEM OVERVIEW**
&nbsp;&nbsp;2.1 System Objectives
&nbsp;&nbsp;2.2 System Scope and Limitations
&nbsp;&nbsp;2.3 Benefits
&nbsp;&nbsp;2.4 Assumptions

**3. SYSTEM ANALYSIS**
&nbsp;&nbsp;3.1 Background of the Existing System
&nbsp;&nbsp;3.2 Business Processes
&nbsp;&nbsp;&nbsp;&nbsp;3.2.1 Context Diagram
&nbsp;&nbsp;&nbsp;&nbsp;3.2.2 Diagram 0
&nbsp;&nbsp;&nbsp;&nbsp;3.2.3 Flow Chart

**4. SYSTEM REQUIREMENTS**
&nbsp;&nbsp;4.1 Functional Requirements
&nbsp;&nbsp;4.2 User Requirements
&nbsp;&nbsp;4.3 Input Requirements
&nbsp;&nbsp;4.4 Output Requirements
&nbsp;&nbsp;4.5 Control Requirements

**5. SYSTEM DEVELOPMENT PLAN**
&nbsp;&nbsp;5.1 Development Alternatives
&nbsp;&nbsp;&nbsp;&nbsp;5.1.1 Packaged Software
&nbsp;&nbsp;&nbsp;&nbsp;5.1.2 Software as a Service
&nbsp;&nbsp;5.2 Development Methodology
&nbsp;&nbsp;5.3 New System
&nbsp;&nbsp;&nbsp;&nbsp;5.3.1 Entity Relationship Diagram
&nbsp;&nbsp;&nbsp;&nbsp;5.3.2 Context Diagram
&nbsp;&nbsp;&nbsp;&nbsp;5.3.3 Diagram 0
&nbsp;&nbsp;&nbsp;&nbsp;5.3.4 Flow Chart
&nbsp;&nbsp;&nbsp;&nbsp;5.3.5 Use Case Diagram
&nbsp;&nbsp;&nbsp;&nbsp;5.3.6 HIPO Chart
&nbsp;&nbsp;&nbsp;&nbsp;5.3.7 System Architecture

**6. SYSTEM FEATURES, LIMITATIONS AND FUTURE ENHANCEMENT**
&nbsp;&nbsp;6.1 System Features
&nbsp;&nbsp;6.2 Limitations
&nbsp;&nbsp;6.3 Future Enhancements

**7. SUMMARY**

**8. CONCLUSIONS**

**9. RECOMMENDATIONS**

**REFERENCES**

&nbsp;&nbsp;Appendix – A List of Useful Websites
&nbsp;&nbsp;Appendix – B List of Useful Books
&nbsp;&nbsp;Appendix – C List of Resource Persons
&nbsp;&nbsp;Appendix – D List of Other References
&nbsp;&nbsp;Appendix – E User's Manual
&nbsp;&nbsp;Appendix – F Screen Shots
&nbsp;&nbsp;Appendix – G Documentation: Manuscript (softcopy)
&nbsp;&nbsp;Appendix – H Documentation: System (softcopy)
&nbsp;&nbsp;Appendix – I Sample Source Codes
&nbsp;&nbsp;Appendix – J Technical Curriculum Vitae

<div style="page-break-after: always;"></div>

## LIST OF TABLES

Table 1. Council Committees and Their Scope
Table 2. User Roles and Dashboard Access
Table 3. Permission Keys and Their Meaning
Table 4. Document Types Accepted by the DTN Request Form
Table 5. Packaged Software Used in the Development of the System
Table 6. Comparison of the Existing Systems and the Proposed System
Table 7. List of Resource Persons
Table 8. Member Workspace Tabs and Their Use
Table 9. Executive Workspace Tabs and Their Use
Table 10. List of Screenshots
Table 11. Manuscript Softcopy Details
Table 12. System Softcopy Details

<div style="page-break-after: always;"></div>

## LIST OF FIGURES

Figure 1 Fishbone Diagram of the Existing System
Figure 2 Context Diagram of the Existing System
Figure 3 Diagram 0 of the Existing System
Figure 4 Flow Chart of the Existing System
Figure 5 Gantt Chart of the Project
Figure 6 Entity Relationship Diagram (ERD) of the Proposed System
Figure 7 Context Diagram of the Proposed System
Figure 8 Diagram 0 (Level 0 Data Flow Diagram) of the Proposed System
Figure 9 Flow Chart of the Proposed System
Figure 10 Use Case Diagram of the Proposed System
Figure 11 HIPO Chart of the Proposed System
Figure 12 System Architecture of the Proposed System

<div style="page-break-after: always;"></div>

# 1. INTRODUCTION

Advances in information and communication technology have changed how organizations record their transactions and how their members reach them. Student councils are a clear case: they handle a small but steady stream of requests, decisions, and events, and they do so through officers who change every academic year, who hold other academic responsibilities, and who are almost never in the same room at the same time. When the Council's records live in printed forms, shared spreadsheets, group chats, and email, the record is only as reliable as whoever remembers to copy it over.

In the Philippines, this is a familiar problem in both business and school settings. The Department of Trade and Industry (n.d.), drawing on the Philippine Statistics Authority's 2023 List of Establishments, reports that micro, small, and medium enterprises make up 99.63% of the country's 1,246,373 business enterprises and provide 66.97% of total employment, and most of these organizations keep their records with the same mix of paper and spreadsheets. Educational and student institutions show the same pattern, with documents circulating as attachments and acknowledgements given verbally or through chat. The Bangko Sentral ng Pilipinas likewise reported that 57.4% of the volume of retail payments in 2024 was already digital ("Cashless Transactions Now Dominate," 2025), which shows that members of the academic community expect to complete transactions online rather than in person.

These conditions are present at the Supreme Student Council of Batangas State University ARASOF-Nasugbu Campus. The Council issues Document Tracking Numbers to officers who need an official record of a resolution, memorandum, endorsement letter, minutes of the meeting, or activity plan. It monitors attendance at events and duty assignments. It records leaves of absence. It reviews fund requests submitted by committees and projects. Each of these processes has an official form, and each of them was, until this study, handled outside any single system.

In response, the proponents designed the Web-Based Supreme Student Council Unified Internal Mechanism, called DALUYAN, which means to carry something across the water, the same way the Council carries a request from the officer who files it to the office that decides on it. DALUYAN gives every officer one account, one workspace, and one record. Officers can file Document Tracking Number requests for any of twelve document types, log their attendance at events and duty assignments, file leaves of absence for themselves or for a peer they are authorized to represent, submit fund requests with their resolution and e-signature, and read the weekly attendance report of their committee. The Secretariat, the Finance Committee, the adviser, and the higher executives receive the corresponding queues, where they release the DTN, approve or reject attendance, decide on leaves, and release or reject fund requests, with the decision, its author, and its timestamp stored together.

The system is built with HTML5, CSS3, JavaScript, and a custom design system for the front end, CodeIgniter 4 and PHP 8 for the application server, and MySQL for the database, using Visual Studio Code as the editor and the PHP command-line server during development. It follows the Systems Analysis and Design (SAD) approach: the proponents gathered facts about the existing process through interviews, analyzed it with a fishbone diagram and process models, defined the requirements, and then designed the new system and its database.

## 1.1 Background of the Study

The Supreme Student Council – ARASOF-Nasugbu Campus is the highest student governing body of the campus. It is led by the President, supported by the Vice President for Internal Affairs and the Vice President for External Affairs, and served by officers who hold specific offices: the Secretary General and Deputy Secretary General for records, the Finance Officer, Deputy Finance Officer, and Auditor for funds, the Business Manager for procurement, and the Public Relations Officer for information. Beneath the Council's board, ten standing committees carry out its programs:

**Table 1. Council Committees and Their Scope**

| Committee | Council Role | Scope |
|---|---|---|
| CommAIRS | Records and archival | Document Tracking Number requests, records security, and the consolidated attendance record |
| CommFIMA | Finance and audit | Fund requests, liquidation, and financial review |
| CommCREL | Community relations | Community and external linkages |
| CommPROL | Procurement and logistics | Procurement, supplies, and logistical support |
| CommAACE | Academic affairs and events | Academic activities and campus events |
| CommCAP | Creative arts and publications | Publications, graphics, and creative output |
| CommVIDTO | Video documentation | Video coverage and technical operations |
| CommSSG | Student support | Student support and grievances |
| CommDRRM | Disaster risk reduction | Disaster risk reduction and management |
| CommSDG | Sustainable development | Sustainable Development Goal programs |

Every committee has a Head, some have a Co-Head, and each has members. The officer roster is large and changes every academic year; at the time of this study it contained dozens of officers across the ten committees, the executive board, and the class governors.

The Council's work is organized around four recurring transactions, and the interviews confirmed that each one is handled through its own channel.

**Document Tracking Number requests.** An officer who has accomplished a resolution, memorandum, endorsement letter, request letter, minutes of the meeting, activity plan, narrative report, evaluation report, in-campus or off-campus activity request, or CHED Memorandum No. 63 requirement submits the accomplished request form to the Secretariat. The Secretariat reviews the submission, assigns a Document Tracking Number, writes the number and its remarks into the form, and returns it to the requestor, who then uses the number in the document itself. The Council's technical specification for this form (SSC DTN Request Form – Technical Specification, A.Y. 2026–2027) already describes the intended lifecycle in precise terms: a submission begins with the status PENDING, the Secretariat reviews it within twenty-four hours, enters the assigned DTN and notes into a remarks field reserved for its use, and triggers a release notification to the requestor. It also fixes the twelve accepted document types, the three requestor classifications, the executive officer and committee positions, and the consent requirement under Republic Act No. 10173, the Data Privacy Act of 2012. That specification was the clearest statement of a process that had no system to enforce it.

**Attendance at events and duty assignments.** Attendance is taken onsite. Officers assigned to an event or a duty schedule sign a sheet, and the committee head later consolidates the sheets into the weekly attendance report that the Council reads. When an officer cannot attend, the correction is raised through chat and depends on the committee head remembering to adjust the record.

**Leaves of absence.** An officer who cannot attend informs the committee head and the Secretary General, usually through a private message, and the reason is kept in the conversation. There is no standing form, no decision record, and no archive, so a leave cannot be verified after the fact and the same absence can be counted as both a leave and an unexcused absence.

**Fund requests.** A committee or project head prepares the activity budget and its resolution, prints and signs both, and forwards them to the Finance Committee. The Finance Officer re-adds the figures, checks the resolution against the budget, and the Council either approves the release or returns the request. The accomplished forms are kept as printed copies and as attachments in email, and the summary that the Council reads is prepared by hand.

Three conditions run through all four processes. First, the same information is entered more than once: by the requestor on the form, by the Secretariat in its logbook, and by whoever consolidates the report. Second, the decision and its reason are separated from the request: the DTN sits in a logbook, the approval sits in a chat thread, and the fund release sits in a printed copy. Third, a request lives in only one officer's possession, so when that officer is unavailable, or when the academic year ends and the officers change, the Council has no reliable way to answer a simple question: what was filed, what was decided, and by whom.

When asked what the Council needed most, the adviser and the officers named the same things repeatedly: a single place where a request is filed and tracked, their own record visible to them without asking anyone, and reports that the Secretariat and the Finance Committee do not have to retype. They also stressed the practical constraint of a student organization: the system has to run on ordinary shared hosting, work in a browser on a phone, and be maintainable by the next set of officers rather than only by its original developers.

Taken together, these findings show that the Council's existing process, although workable, depends on manual practices in recording, routing, deciding, and consolidating. This is the background of the study. DALUYAN was designed to bring document tracking, attendance, leave, and fund request handling into one database-backed web application, so that a request is entered once, routed by permission rather than by memory, decided with its reason recorded, and reported without retyping.

## 1.2 Intended Audiences

This document is intended for the people who will use, manage, evaluate, develop, or build upon DALUYAN. The first four groups below are the users of the system; the remaining groups are readers of the documentation.

1. **Council Officers (system users).** The executive board officers, governors, committee heads, co-heads, and members of the SSC who use the member workspace to file DTN requests, log attendance, file leaves, submit fund requests, and read their committee's attendance report. They are not expected to have a technical background, only a device with a compatible web browser and an Internet connection. Section 2 and Section 4 describe what the system offers them, and the User's Manual (Appendix E) shows how to use it.

2. **Secretariat / CommAIRS (system user).** The Secretary General, Deputy Secretary General, and CommAIRS officers who review DTN requests, release the assigned tracking number with remarks, and read the consolidated attendance record. Section 4 states the requirements, Section 5.3 shows the design, and Appendix E describes the review queue.

3. **Finance Committee / CommFIMA (system user).** The Finance Officer, Deputy Finance Officer, Auditor, and CommFIMA officers who review fund requests, verify the resolution and the e-signature, and release or reject the amount. Section 5.3.5 and Section 6.1 describe the queue and its rules.

4. **Adviser and Higher Executives (system users).** The Council adviser, the President, and the two Vice Presidents, who hold council-wide oversight: they see every queue regardless of committee assignment, approve across committees, and create the event schedules used for attendance. Their absolute access is described in Section 2.2 and Section 4.5.

5. **Project Proponents (system developers).** The group that analyzes, designs, develops, and tests the system. The document serves as their guide and record, since it states the requirements the system must satisfy and the design decisions behind it, including the diagrams, the database design, and the sample source codes (Appendix I).

6. **Course Instructor and Panel of Evaluators.** The faculty members of Batangas State University ARASOF-Nasugbu Campus who review the documentation to assess whether the project follows the SAD process and meets its stated objectives. They will read the whole document, particularly Sections 3 to 5, together with the manuscript and system softcopies (Appendix G and Appendix H).

7. **Future Researchers and Developers.** Students, researchers, and the officers of succeeding academic years who may maintain or extend the system. Section 5, Section 6 (System Features, Limitations and Future Enhancement), and Section 9 (Recommendations) are the most relevant to them, particularly the note that the officer roster and the permission matrix change every year.

<div style="page-break-after: always;"></div>

# 2. SYSTEM OVERVIEW

DALUYAN is a web-based internal mechanism for the Supreme Student Council. It replaces the Council's scattered forms, spreadsheets, and chat threads with one platform that holds the Council's directory, routes each request to the office that decides on it, records the decision with its author and timestamp, and consolidates the results into reports. It has a public side, which publishes the adviser, the higher executives, and the committee directory, and an authenticated side, which has two workspaces: one for the officers who file requests, and one for the officers who decide on them.

The authenticated side is permission aware. Every officer holds a role and one or more committee assignments, and every action in the system is checked against both. A committee member sees the requests of their own committee. A committee head or co-head sees the same set and can act on it. The adviser and the higher executives see everything. This is the core design decision of the system: routing is decided by the database, not by who happens to receive a message.

## 2.1 System Objectives

The overall goal of DALUYAN is to develop a web-based internal mechanism for the Supreme Student Council that records every request once, routes it to the correct office automatically, keeps the decision and its reason together with the request, and produces the Council's reports without manual consolidation.

Specifically, the system aims to:

- Provide a public directory of the adviser, the higher executives, and the ten committees, with each officer's position, committee, and institutional e-mail address.
- Provide a secure login for every officer, with passwords stored as one-way hashes and repeated failed attempts rate limited.
- Enforce role-based and committee-scoped access, so that an officer can act only on the requests and reports their office covers.
- Allow officers to file Document Tracking Number requests for the twelve official document types, with the consent required by the Data Privacy Act of 2012, and to see the assigned number and its remarks once released.
- Allow the Secretariat to review DTN requests, assign and release the tracking number, record its remarks, and notify the requestor.
- Provide an event duty tracker in which event schedules are created by the authorized offices and attendance is logged per officer, per event, and per duty action.
- Allow attendance logged by an officer to be submitted for approval, and allow the approving office to approve or reject the entry with remarks.
- Allow officers to file a leave of absence, for themselves or for a peer when their assignment permits it, and allow the reviewing office to approve or reject it with a recorded reason.
- Allow committees and project heads to submit fund requests with the amount, the activity, the project head, the resolution file, and the e-signature file, and allow the Finance Committee to release or reject the request with remarks.
- Provide each workspace with counters that show how many requests are still pending for the signed-in officer, so the queue is visible without opening it.
- Support bulk entry through Excel workbooks for DTN requests, duty attendance, leaves, events, and fund requests, with the same validation as the single-entry forms.
- Keep an archive of decided requests so the queue stays pending-only and the Council's history stays readable.
- Keep organized database records of officers, committees, roles, permissions, requests, attendance, leaves, fund requests, and every review decision.
- Produce the consolidated weekly attendance report and the per-committee reports that the Council currently prepares by hand.

## 2.2 System Scope and Limitations

DALUYAN covers the internal mechanism of the Supreme Student Council of Batangas State University ARASOF-Nasugbu Campus for the A.Y. 2026–2027 roster and beyond, since the roster and the permission matrix are maintained in the database rather than in code.

**Covered by the system.**

- **Identity and access.** Officers sign in with their institutional account. Passwords are hashed; failed attempts are counted and limited; every request is checked against the officer's role and committee assignments. Sessions carry a cross-site request forgery token that is validated on every state-changing call.
- **Council directory.** The public landing page lists the adviser, the two higher executives and the President, and every committee with its officers, read live from the database. Officers who are declared not visible in the directory are excluded from the public view while remaining in the system.
- **Document tracking.** Twelve document types, three requestor classifications, executive board and committee positions, the privacy consent, and the Secretariat's remarks field. Requests carry a unique request code, and a sequence table issues the tracking number by year.
- **Duty attendance.** Event schedules, per-event assignment of officers, attendance records with check-in and check-out times and computed hours, and attendance entry requests that a third party raises and an approving office decides.
- **Leave.** Leave requests with a date range, a reason, and a committee, reviewed with remarks and archived once decided.
- **Fund requests.** Fund requests with the total amount, the event, the project head and position, the resolution file, the e-signature file, the privacy consent, the review decision, and the e-mail delivery state.
- **Reporting.** The weekly consolidated attendance report, per-committee attendance reports, and per-officer activity records.
- **Administration.** Account activation, role and permission assignment through the database, committee assignment, and directory ordering and visibility.
- **Bulk entry.** Excel import for DTN requests, duty attendance, leaves, events, and fund requests.

**Limitations.**

- The system is built for one organization and one campus. It has no multi-tenant or multi-campus separation.
- The tracking number sequence is per year and per installation; it does not coordinate with a university-wide numbering authority.
- Attendance is recorded, not verified. An officer or an approving office is the source of truth for who was present, and the system cannot confirm presence on its own.
- The system does not integrate with a payment system or a courier. Fund requests record and route the request; the actual release of money remains with the Finance Office's own process.
- File uploads are limited to the resolution and e-signature of fund requests; DTN requests attach no files, because the tracked document itself circulates outside the system.
- E-mail is sent through PHP's `mail()` function and only when a sender address is configured. When mail is unavailable, the request still succeeds and the delivery state is recorded as pending or failed, with a retry action available to the reviewer.
- The directory shows institutional e-mail addresses, not personal accounts, and the system offers no password recovery beyond what the Council's administrator can do.
- Officers who leave the Council are deactivated rather than deleted, so their records remain attributable.

## 2.3 Benefits

**For the Council officers (requestors).** Every request is filed once and stays visible. An officer can see the status of a DTN request and the number once released, the attendance they have logged and whether it was approved, the leaves they have filed and how they were decided, and the fund requests their committee submitted. Nothing has to be asked of the Secretary General through chat.

**For the Secretariat / CommAIRS.** The review queue is the work list. Requests arrive already classified, a request code is generated automatically, the remarks field belongs to the Secretariat by design, and the release notification is triggered by the decision rather than remembered afterwards. The consolidated attendance report is produced from stored records instead of retyped sign-in sheets.

**For the Finance Committee / CommFIMA.** Fund requests arrive in a uniform record with the amount, the activity, the project head, the resolution, and the e-signature together, so the reviewer reads one page instead of tracking attachments across an inbox. Every decision records who decided, when, and why, which is the audit trail the audit function exists to provide.

**For the Adviser and Higher Executives.** Oversight is immediate: the dashboard counters show what is pending, and every queue is visible regardless of committee. The archive holds the decided requests so that a question about a past resolution is answered from a record rather than from someone's memory.

**For the Council as an organization.** The system keeps its own memory across academic years. The roster changes every year, but the requests, the decisions, and their authors do not disappear with the officer who handled them.

**For the proponents.** The project provided hands-on experience in analyzing a real organization's process, modeling it, designing a normalized database, implementing a permission matrix, and delivering a system that runs on ordinary shared hosting.

**For future researchers.** The design, particularly the role-and-committee permission model and the request-and-review pattern shared by four different transaction types, is a reusable reference for other student organizations and small offices with the same problem.

## 2.4 Assumptions

The proponents made the following assumptions during the analysis, design, and development of DALUYAN.

1. The Council maintains its officer roster, committee assignments, and roles in the database, and the Secretariat or the administrator keeps it current at the start of every academic year.
2. Every officer has an institutional e-mail account and access to a browser on a phone or a computer.
3. The information an officer enters, particularly the requestor name, the document type, the project title, the amount, and the dates of a leave, is accurate and complete.
4. The reviewing office acts on a request within the response time the Council sets for itself, which the DTN specification places at twenty-four hours.
5. The attendance recorded by the officer logging it, and the approval given by the approving office, reflect what actually happened at the event.
6. The host provides PHP 8.2 or later with the MySQL extensions, a MySQL or MariaDB database, and a web server with URL rewriting; the deployment described in Appendix H assumes shared hosting with these features.
7. E-mail delivery depends on the host's mail configuration, and a failure to deliver does not invalidate the request.
8. The Council's rules on which office decides which request are expressed in the permission matrix, and changing those rules is a configuration task rather than a code change.

<div style="page-break-after: always;"></div>

# 3. SYSTEM ANALYSIS

## 3.1 Background of the Existing System

The existing system of the Supreme Student Council combines paper forms and personal office files with two shared digital tools: a spreadsheet that holds the officer directory, and a set of Microsoft Word templates that hold the DTN request form and the fund request form. Attendance is taken on sign-in sheets, and the decisions that follow a request are given in person, by chat, or by e-mail. No single system holds the request, its status, and its decision together.

The Council's DTN process is the most formalized of the four, and its own technical specification confirms that the intended flow was still manual at every step: the requestor accomplishes the form, the Secretariat reviews it and writes the assigned tracking number and remarks into a field reserved for its use, and a release notification follows. The same specification lists the twelve document types, the three requestor classifications, and the consent required by the Data Privacy Act of 2012, which shows that the rules already existed in writing; what was missing was a system to enforce them.

To organize the causes of the problem, the proponents used a fishbone (cause-and-effect) diagram. The effect, or problem, is that the Council's requests, attendance, leaves, and fund records are incomplete and cannot be relied on when they are needed. The causes were grouped into six categories.

```mermaid
graph LR
    M["METHOD<br/>· Paper forms and Word templates<br/>· No fixed turnaround for review<br/>· Routing depends on who is told"]
    P["PEOPLE<br/>· Officers hold academic load<br/>· Knowledge leaves with the officer<br/>· Retyping between offices"]
    R["RECORDS<br/>· Form, logbook and chat diverge<br/>· Decisions stored apart from requests<br/>· No archive after the year ends"]
    T["TECHNOLOGY<br/>· Spreadsheet directory, no system<br/>· No shared request status<br/>· No import or reporting tool"]
    I["INVENTORY OF DATA<br/>· Officer roster maintained by hand<br/>· Committees and roles not linked<br/>· Duplicate officer entries"]
    S["SERVICE<br/>· Requestor must ask for status<br/>· No record visible to the officer<br/>· Reports retyped weekly"]
    X(("Problem:<br/>Council requests, attendance,<br/>leaves and fund records are<br/>incomplete and unverifiable"))
    M --> X
    P --> X
    R --> X
    T --> X
    I --> X
    S --> X
```

**Figure 1 Fishbone Diagram of the Existing System**

**Method / Process.** Each of the four processes runs on its own channel, and none of them has a fixed turnaround. A DTN request waits for the Secretariat to be free; a fund request waits for the Finance Officer to re-add the figures; an attendance sheet waits for whoever consolidates the week. Because routing is verbal, a request can sit with an officer who is not the right one, and nobody notices until the requestor asks.

**People.** The officers are students. They carry academic loads, they hold other responsibilities, and they change every academic year. The knowledge of how a request is supposed to move lives with the officer rather than with the process, so each turnover loses part of it, and every transaction involves retyping between the requestor's file and the receiving office's file.

**Records / Data.** The same transaction exists in more than one place, and the copies disagree. The request form holds the document title, the Secretariat's logbook holds the tracking number, the chat thread holds the approval, and the printed fund request holds the amount. Nothing links them, so answering "was this released, and by whom" means reading three sources.

**Technology.** The Council's only shared digital asset is the officer directory spreadsheet. There is no request system, no status page, and no reporting tool, so the Council cannot query its own history and cannot import a batch of records even when one exists.

**Data integrity (inventory of records).** The directory is maintained by hand, so the officer roster, the committee assignments, and the roles are not enforced anywhere. An officer appears once in the directory and again in a committee list, and a misspelled committee name in one file breaks the link between the two.

**Customer service.** The requestor has no way to check status. Every question costs the Secretariat a search, and the weekly report is retyped from sheets that were themselves handwritten.

Taken together, the causes show that the problem comes from the absence of one platform that holds the request, the decision, and the report, and that enforces the Council's own written rules. This is the gap DALUYAN is designed to close.

## 3.2 Business Processes

### 3.2.1 Context Diagram

```mermaid
graph LR
    C["Council Officer<br/>requestor"]
    P(("0<br/>SSC Internal<br/>Request Handling"))
    S["Secretariat /<br/>CommAIRS"]
    F["Finance Committee /<br/>CommFIMA"]
    A["Adviser and<br/>Higher Executives"]
    C -->|"accomplished form,<br/>resolution, e-signature"| P
    P -->|"status, tracking number,<br/>decision"| C
    S -->|"tracking number,<br/>remarks, approval"| P
    P -->|"pending requests,<br/>consolidated attendance"| S
    F -->|"release or reject,<br/>remarks"| P
    P -->|"fund requests, amounts,<br/>attached files"| F
    A -->|"decisions, event schedules"| P
    P -->|"queues, reports, records"| A
```

**Figure 2 Context Diagram of the Existing System**

The context diagram shows the existing process as a single process (Process 0) and the four external entities that exchange data with it: the Council Officer, the Secretariat / CommAIRS, the Finance Committee / CommFIMA, and the Adviser and Higher Executives.

**Council Officer.** Sends the accomplished form, the resolution, and the e-signature, and in return asks for the status of the request, the assigned tracking number, and the decision. In practice the officer obtains these by visiting the office or by messaging an officer.

**Secretariat / CommAIRS.** Receives the pending requests and the attendance sheets, and returns the assigned tracking number, the remarks, and the approval. It also produces the consolidated attendance record by hand.

**Finance Committee / CommFIMA.** Receives the fund requests with their amounts and attached files, and returns the release or rejection with remarks after the figures are re-added.

**Adviser and Higher Executives.** Give the decisions that the Council acts on and the schedule of events that attendance is taken against, and receive the queues, the reports, and the records.

The diagram makes clear that four offices exchange data through one process that has no shared store. Each handoff is a chance for a record to be lost, and none of the entities can see the state of a request without asking another.

### 3.2.2 Diagram 0

```mermaid
graph TD
    C["Council Officer"]
    S["Secretariat / CommAIRS"]
    F["Finance Committee / CommFIMA"]
    A["Adviser / Higher Executives"]
    D1[("D1 Officer Directory<br/>and assignments")]
    D2[("D2 DTN logbook")]
    D3[("D3 Attendance sheets")]
    D4[("D4 Leave messages")]
    D5[("D5 Fund request files")]
    P1["1.0 Receive and Route<br/>Requests"]
    P2["2.0 Assign Document<br/>Tracking Number"]
    P3["3.0 Record and Consolidate<br/>Attendance"]
    P4["4.0 Record Leave of<br/>Absence"]
    P5["5.0 Review and Release<br/>Fund Requests"]
    P6["6.0 Prepare Council<br/>Reports"]
    C -->|"request form,<br/>leave notice,<br/>fund request"| P1
    P1 -->|"request details"| P2
    P1 -->|"leave notice"| P4
    P1 -->|"fund request"| P5
    S -->|"tracking number,<br/>remarks"| P2
    S -->|"attendance sheets"| P3
    F -->|"release or reject"| P5
    A -->|"decisions,<br/>event schedule"| P3
    A -->|"decisions"| P4
    D1 -->|"committee and role"| P1
    P2 -->|"assigned number,<br/>entry"| D2
    P3 -->|"attendance entry"| D3
    P4 -->|"leave entry"| D4
    P5 -->|"fund request entry"| D5
    D2 -->|"tracking records"| P6
    D3 -->|"attendance records"| P6
    D4 -->|"leave records"| P6
    D5 -->|"fund records"| P6
    P6 -->|"weekly attendance report,<br/>summary of requests"| S
    P6 -->|"council reports"| A
    P2 -->|"tracking number,<br/>release notice"| C
    P3 -->|"attendance status"| C
    P4 -->|"leave decision"| C
    P5 -->|"fund decision"| C
```

**Figure 3 Diagram 0 of the Existing System**

Diagram 0 breaks the existing system into six processes and five data stores.

**1.0 Receive and Route Requests.** Takes the accomplished forms, the leave notices, and the fund requests from the officers, consults the officer directory for the committee and role that should receive each one, and passes each request to the process that handles it. Because the routing rule lives with the person and not with the data, this process is the weakest link in the existing system.

**2.0 Assign Document Tracking Number.** Receives the request details, takes the tracking number and the remarks from the Secretariat, and records the entry in D2. It returns the number and the release notice to the requestor.

**3.0 Record and Consolidate Attendance.** Receives the event schedule and the decisions from the adviser and higher executives, and the sign-in sheets from the Secretariat, and records the attendance entries in D3. The consolidation of the weekly report is part of this process and is done by hand.

**4.0 Record Leave of Absence.** Receives the leave notice and the decision, and records the leave entry in D4, which in practice is a chat thread or a personal note.

**5.0 Review and Release Fund Requests.** Receives the fund request, re-adds its figures, and records the release or rejection with its remarks in D5.

**6.0 Prepare Council Reports.** Collects the tracking records from D2, the attendance records from D3, the leave records from D4, and the fund records from D5, and produces the weekly attendance report and the summary of requests for the Secretariat and the higher executives.

**Data stores.** D1 Officer Directory and assignments, D2 DTN logbook, D3 Attendance sheets, D4 Leave messages, D5 Fund request files.

The diagram shows that the four transaction types are stored in four separate places, that the officer directory is the only shared reference, and that process 6.0 exists only because the other five processes do not share a store.

### 3.2.3 Flow Chart

```mermaid
flowchart TD
    A([START]) --> B["Officer identifies<br/>the transaction"]
    B --> C{"Transaction<br/>type?"}
    C -->|"Document tracking"| D["Accomplish DTN<br/>request form"]
    D --> E["Submit to<br/>Secretariat"]
    E --> F["Secretariat reviews<br/>the submission"]
    F --> G{"Complete and<br/>valid?"}
    G -->|"No"| H["Return to requestor<br/>for correction"]
    H --> D
    G -->|"Yes"| I["Write the tracking number<br/>and remarks in the logbook"]
    I --> J["Return the number to<br/>the requestor"]
    C -->|"Attendance"| K["Sign the attendance<br/>sheet at the event"]
    K --> L["Committee head collects<br/>the sheets"]
    L --> M["Consolidate the<br/>weekly report by hand"]
    C -->|"Leave of absence"| N["Inform the committee head<br/>and Secretary General"]
    N --> O["Reason kept in the<br/>chat thread"]
    O --> P["Absence is recorded<br/>as leave or unexcused"]
    C -->|"Fund request"| Q["Prepare the budget<br/>and the resolution"]
    Q --> R["Print, sign, and forward<br/>to the Finance Committee"]
    R --> S["Finance Officer re-adds<br/>the figures"]
    S --> T{"Figures agree with<br/>the resolution?"}
    T -->|"No"| U["Return the request<br/>for correction"]
    U --> Q
    T -->|"Yes"| V{"Council<br/>approves?"}
    V -->|"No"| W["Return the request<br/>with the reason"]
    V -->|"Yes"| X["Release the fund<br/>and keep the printed copy"]
    J --> Y["Record the transaction<br/>in the reports"]
    M --> Y
    P --> Y
    X --> Y
    Y --> Z([END])
```

**Figure 4 Flow Chart of the Existing System**

The flow chart follows a transaction from start to finish and splits into four paths after the decision on the transaction type.

**Document tracking path.** The officer accomplishes the request form and submits it to the Secretariat, which reviews it. If the submission is incomplete, it is returned and the officer corrects it. If it is complete, the Secretariat writes the tracking number and remarks in the logbook and returns the number. The number is then used in the document and the transaction is recorded in the reports.

**Attendance path.** The officer signs the attendance sheet at the event, the committee head collects the sheets, and the week's report is consolidated by hand before it is recorded.

**Leave path.** The officer informs the committee head and the Secretary General through a private message, the reason stays in the thread, and the absence is later recorded as either a leave or an unexcused absence depending on what the consolidating officer remembers.

**Fund request path.** The committee prepares the budget and the resolution, prints and signs them, and forwards them to the Finance Committee, which re-adds the figures. If the figures disagree, the request is returned. If they agree, the Council decides; a rejection returns the request with its reason, and an approval releases the fund and keeps the printed copy.

All four paths end at the recording of the transaction in the reports. The chart highlights the manual steps that the fishbone diagram identified: the writing of the tracking number into a logbook, the collection and consolidation of the sheets, the retention of a leave reason in a chat thread, and the re-adding of the fund figures.

<div style="page-break-after: always;"></div>

# 4. SYSTEM REQUIREMENTS

## 4.1 Functional Requirements

**Account and directory management.**

- Allow officers to log in with their institutional e-mail address or student number and their password.
- Store passwords as one-way hashes and limit repeated failed login attempts.
- Allow the administrator or the Secretariat to activate or deactivate an officer account without deleting the officer's records.
- Display the adviser, the higher executives, and the committee directory, with each officer's position, committee, and institutional e-mail address.
- Allow directory visibility, ordering, and committee assignment to be maintained in the database rather than in code.

**Document tracking.**

- Allow an officer to file a Document Tracking Number request with the requestor's name, classification, and position, and the document type, project title, and purpose.
- Require the consent required by the Data Privacy Act of 2012 before a request can be submitted.
- Generate a unique request code for every submission and record the officer who filed it and when.
- Allow the Secretariat to review a pending request, assign and release the tracking number, and record its remarks in a field reserved for the Secretariat.
- Allow the Secretariat to reject a request with a reason.
- Notify the requestor of the assigned number or the rejection, and record the delivery state of the notification.
- Allow the requestor to see the status of their own requests and the assigned number once released.

**Duty attendance.**

- Allow the authorized offices to create and update event schedules with the event name, date, and venue, and to assign officers to the event.
- Allow an officer to log attendance for themselves, or for a peer when their assignment permits it, recording the event, the venue, the duty action, and the time.
- Allow an attendance entry raised by a third party to be submitted for approval, and allow the approving office to approve or reject it with remarks.
- Compute the hours of an attendance record from its check-in and check-out times.
- Display the attendance records and the weekly consolidated report that the officer's office is permitted to see.

**Leave of absence.**

- Allow an officer to file a leave of absence with a date range, a committee, and a reason, for themselves or for a peer when their assignment permits it.
- Allow the reviewing office to approve or reject the leave with remarks, and record the reviewer and the time of the decision.
- Move a decided leave out of the pending queue and into the archive.

**Fund requests.**

- Allow a committee or project head to submit a fund request with the total amount, the activity name, the complete event name, the project head and position, the resolution file, the e-signature file, and the privacy consent.
- Generate a unique request code for every fund request and record the officer who submitted it and when.
- Allow the Finance Committee, the Finance Officer, or an office with council-wide oversight to release or reject the request with remarks; require remarks when a request is rejected.
- Record the delivery state of the confirmation and notification e-mails and allow a failed delivery to be retried.
- Display the amounts already requested, released, and rejected, and the count of pending requests.

**Bulk entry.**

- Allow DTN requests, duty attendance, leaves, event schedules, and fund requests to be imported from an Excel workbook with the same validation as the single-entry forms.
- Report the accepted and rejected rows of an import, with the reason each row was rejected.

**Reporting and records.**

- Provide the consolidated weekly attendance report and the per-committee attendance report.
- Provide per-officer activity records and per-committee records.
- Keep an archive of decided DTN, leave, and fund requests.
- Show the count of pending requests in each queue on the dashboard and in the navigation.

**Administration and audit.**

- Allow roles and permissions to be assigned through the database, including committee-scoped permissions.
- Record the reviewing officer, the timestamp, and the remarks for every decision.
- Expose the request and decision history for any officer permitted to see it.

## 4.2 User Requirements

The system needs to be operated by a user with the following attributes or abilities.

- Officers must have basic knowledge of using a computer, smartphone, or other Internet-enabled device.
- The user should be familiar with the use of a web browser that is compatible with the site.
- Officers must be able to sign in with the institutional e-mail address or student number issued to them and keep their password private.
- Officers must know how to complete a request form completely, particularly the document type, the project title, the dates of a leave, and the amount of a fund request.
- Committee heads and co-heads must understand which requests their committee is responsible for, since the system routes by committee assignment and not by position title.
- The Secretariat must be able to read a submission, judge whether the attached document matches the declared document type, and write a remark that the requestor can act on.
- The Finance Committee must be able to check a fund request's amount against its resolution and e-signature before releasing it.
- The adviser and the higher executives should be able to interpret the counters, the queue totals, and the reported amounts, and to create and update event schedules.
- An officer assigned as an approving authority must be able to recognize the difference between an entry that was logged for themselves and one that was logged for a peer, since the second requires approval.

## 4.3 Input Requirements

The system requires the following inputs to perform its functions.

**Officer and access data.** Full name, institutional e-mail address, student number, position, role, committee assignments, and whether the officer appears in the public directory. Passwords are accepted at sign-in and at account activation, never displayed, and never stored in readable form.

**DTN request data.** The privacy consent, the requestor's name in the format "Last Name, First Name, Middle Name", the requestor classification, the executive board or committee position, the document type, the project title, and the purpose of the request.

The twelve document types accepted by the request form are listed in Table 4.

**Table 4. Document Types Accepted by the DTN Request Form**

| Document Type | Definition |
|---|---|
| Executive/Board Resolution | A formal decision or action agreed upon by the executive officers or board members |
| Joint Resolution | A resolution agreed upon and issued by two or more organizations or offices working together |
| Memorandum | An internal document communicating important information, decisions, or reminders |
| Endorsement Letter | A letter expressing official support or recommendation for a person, project, or request |
| Request Letter | A letter requesting a specific action, approval, assistance, or consideration from the Council or a concerned office |
| Minutes of the Meeting | A written summary of what was discussed, decided, and assigned during a meeting |
| Copy of the Approved Plan of Activity | The official copy of the approved plan stating objectives, implementation, schedule, and details |
| Narrative Report | A detailed written account of the implementation, highlights, and results of an activity or event |
| Evaluation Report | A document assessing the success, effectiveness, and impact of a project, program, or event |
| In-Campus Conduct of Activity | A request or documentation for an activity to be held within the university campus |
| Off-Campus Conduct of Activity | A request or documentation for an activity to be held outside the university campus |
| CHED Memorandum No. 63, Series of 2017 Requirements | Required documents and compliance procedures for off-campus activities involving students |

**Attendance data.** The event name, the event date, the venue, the assigned officers, the officer whose attendance is being recorded, the duty action, and the check-in and check-out times.

**Leave data.** The officer filing the leave, the committee, the start date, the end date, and the reason.

**Fund request data.** The total amount, the event name, the complete event name, the project head's name and position, the resolution file, the e-signature file, and the privacy consent.

**Review data.** The decision (approved or rejected, released or rejected), the reviewer's remarks, and for attendance and leave, the specific entry being decided.

**Import data.** An Excel workbook containing the rows for the chosen transaction type, read in the browser and submitted as structured records.

## 4.4 Output Requirements

The system must generate or display the following outputs.

**Authentication and directory.**

- A confirmation that the officer has signed in, and the workspace that matches their role.
- The public directory of the adviser, the higher executives, and the ten committees, with each officer's position, committee, and institutional e-mail address.
- A warning when a sign-in attempt fails, without disclosing whether the e-mail address or the password was wrong.

**Document tracking.**

- A confirmation with the generated request code when a DTN request is submitted.
- The queue of pending requests for the Secretariat, with the requestor, the document type, the project title, and the time filed.
- The assigned tracking number and the Secretariat's remarks, shown to the requestor once released.
- A rejection notice with its reason.
- The delivery state of the confirmation and release notices.

**Attendance.**

- The attendance record for each officer, per event, with the duty action, the times, and the computed hours.
- The queue of attendance entry requests awaiting approval, with the officer who logged the entry and the officer it was logged for.
- The consolidated weekly attendance report and the per-committee report.
- A per-officer activity record.

**Leave.**

- The list of leaves filed by the officer, with their status and the reviewer's remarks.
- The queue of pending leaves for the reviewing office.
- A decision notice with its reason.
- The archived list of decided leaves.

**Fund requests.**

- A confirmation page with the request code when a fund request is submitted.
- The queue of pending fund requests, with the amount, the activity, the project head, and the attached files.
- Totals for the amounts awaiting release, already released, already rejected, and the total requested.
- The decision with its remarks, and the delivery state of the notification e-mail.

**Reports and administration.**

- Counters on the dashboard and in the navigation for each pending queue.
- The archive of decided requests.
- The records view of the officer directory, the committees, and the account activation state.
- Import results showing the accepted rows and the rejected rows with their reasons.

## 4.5 Control Requirements

The system must enforce the following restrictions and controls to maintain security, accuracy, and proper operation.

**Identity and session controls.**

- Officers must sign in with valid credentials before reaching any workspace.
- Passwords must be stored with a one-way hash and must never be displayed or logged.
- Repeated failed sign-in attempts must be counted and limited.
- A session must carry a cross-site request forgery token, and every state-changing request must present it.
- A signed-in officer must be redirected away from the guest pages, and a guest must be redirected to the sign-in page.

**Access controls.** The permission of an officer is the union of the role permissions and the committee scope of the officer's assignments. Table 2 lists the roles and whether each one reaches a workspace; Table 3 lists the permission keys and what each one allows.

**Table 2. User Roles and Dashboard Access**

| Role key | Label | Workspace access |
|---|---|---|
| `adviser` | Adviser | Executive workspace, council-wide oversight |
| `executive` | Higher Executive | Executive workspace, council-wide oversight |
| `higher_executive` | Higher Executive (legacy label) | Executive workspace, council-wide oversight |
| `governor` | Governor | Member workspace |
| `committee_head` | Committee Head | Member workspace, with committee-scoped review |
| `committee_co_head` | Committee Co-Head | Member workspace, with committee-scoped review |
| `committee_member` | Committee Member | Member workspace |
| `officer` | Council Officer | Member workspace |

**Table 3. Permission Keys and Their Meaning**

| Permission key | What it allows |
|---|---|
| `dtn.submit_self` | File a DTN request for the signed-in officer |
| `dtn.submit_committee` | File a DTN request for officers in the assigned committees |
| `dtn.submit_any` | File a DTN request for any officer |
| `dtn.view_committee` | View DTN requests filed under the assigned committees |
| `dtn.view_all` | View every DTN request |
| `dtn.review` | Review a DTN request and release its tracking number |
| `attendance.submit_self` | Log attendance for the signed-in officer |
| `attendance.submit_committee` | Log attendance for officers in the assigned committees |
| `attendance.submit_any` | Log attendance for any officer |
| `attendance.view_committee` | View attendance records of the assigned committees |
| `attendance.view_all` | View every attendance record |
| `attendance.approve_committee` | Approve or reject entry requests of the assigned committees |
| `attendance.approve` | Approve or reject entry requests across all committees |
| `attendance.manage_events` | Create and update event schedules and assignments |
| `leave.submit_self` | File a leave for the signed-in officer |
| `leave.submit_committee` | File a leave for officers in the assigned committees |
| `leave.submit_any` | File a leave for any officer |
| `leave.view_committee` | View leaves filed under the assigned committees |
| `leave.view_all` | View every leave |
| `leave.review_committee` | Approve or reject leaves of the assigned committees |
| `leave.review` | Approve or reject leaves across all committees |
| `reports.view_committee` | View the attendance reports of the assigned committees |
| `reports.view_all` | View the attendance reports of every committee, and use mechanism import |

**Data controls.**

- An officer may act only on the requests and records their permissions and committee assignments cover.
- The adviser and the higher executives hold council-wide oversight and are therefore not limited by committee assignment when they review.
- The Secretariat's remarks field is writable only by an office that may review DTN requests.
- Fund requests may be released or rejected only by the Finance Committee, a Finance Officer, or an office with council-wide oversight, and a rejection must carry remarks.
- Required fields must be completed before a request can be submitted, and the privacy consent must be affirmed where the Data Privacy Act applies.
- A leave whose end date precedes its start date, an amount that is not a positive number, a document type that is not on the accepted list, and a file whose type or size is not allowed must all be rejected with a message the officer can act on.
- A decided request must leave the pending queue and enter the archive, so the queue always reflects outstanding work.
- Imported rows must pass the same validation as single-entry forms, and a rejected row must be reported with its reason instead of failing silently.
- The reviewing officer, the time of the decision, and the remarks must be stored with every decision and must not be editable afterwards through the ordinary interface.

**Output controls.**

- The directory must not display officers who are declared not visible, and must not display a password hash, a session identifier, or any internal identifier to the browser.
- A notification that fails to deliver must not be reported as delivered; its state must be recorded and a retry offered.

<div style="page-break-after: always;"></div>

# 5. SYSTEM DEVELOPMENT PLAN

## 5.1 Development Alternatives

The proponents considered the alternatives available to a student organization: adopt a packaged system, subscribe to software as a service, or build the mechanism in-house. The Council's requirements are narrow but unusual, because the rules that decide who may act on which request are specific to the Council's own positions and committees. The comparison below explains why the third option was chosen.

### 5.1.1 Packaged Software

A packaged system is an application that is installed and configured rather than written. A document management system could hold the DTN logbook, and a forms service could collect the requests, but neither of them knows what a Committee Head is, what a fund request contains, or how the adviser's oversight works.

The system was instead completed using the packaged software listed in Table 5, each of which is a general-purpose tool rather than a ready-made mechanism.

**Table 5. Packaged Software Used in the Development of the System**

| Software | Use in the system | Advantages | Disadvantages |
|---|---|---|---|
| XAMPP (Apache, PHP, MySQL) | Local server for development and testing | Free and easy to install; includes Apache, PHP, MySQL, and phpMyAdmin in one package; the PHP binary can also run the CLI server used during development | Meant for development only; default settings are not secure for production |
| Visual Studio Code | Editor for PHP, HTML, CSS, JavaScript, and SQL | Free and lightweight; many extensions; built-in terminal and source control | Needs extensions for full PHP support; can become heavy with many extensions |
| CodeIgniter 4 (PHP 8.2+) | MVC framework of the application server: routing, filters, sessions, and request handling | Light and fast; clear MVC structure with filters for role-based routing; runs on ordinary shared hosting | Smaller community than Laravel; fewer built-in conveniences; developers must learn its conventions |
| MySQL and phpMyAdmin | Database for officers, committees, roles, permissions, and all four request types | Free, reliable, and widely supported; transactional writes keep the tracking number sequence consistent; phpMyAdmin gives an easy interface | Needs careful design, indexing, and backups; less suited to very large data than enterprise databases |
| Bootstrap-derived design system (`brand.css`) | Layout, cards, forms, tables, and the dark council theme across the public page, the member workspace, and the executive workspace | Consistent appearance; utility classes reduce custom CSS; the same components serve three very different pages | Custom components still have to be written; unused utility classes add weight |
| Font Awesome 6 | Icons for the navigation, the status chips, and the committee marks | Large icon set; consistent visual language | Third-party dependency that is loaded from a CDN |
| SheetJS (client-side) | Reads the Excel workbooks used for the DTN, duty, leave, event, and fund imports, and generates the downloadable templates | Runs in the browser, so the server needs no zip extension; templates are generated from the same definition the importer uses | Parsing happens on the client, so file size is limited by the browser |
| PHP `mail()` transport | Sends the DTN confirmation and release notices and the fund request notifications | No additional library or account; enabled on most shared hosts | Delivery depends on the host's mail configuration; a failure must be recorded rather than assumed |

### 5.1.2 Software as a Service

The services below are relevant to the proposed system because the Council already uses them, or because similar student organizations use them to take and track requests. Table 6 compares them with the proposed system.

**Table 6. Comparison of the Existing Systems and the Proposed System**

| Feature | Google Forms + Sheets | Group chat (Messenger) | Printed forms and Word templates | Proposed system (DALUYAN) |
|---|---|---|---|---|
| Structured request form | Yes | No | Partly | Yes |
| Request status visible to the requestor | No | Partly | No | Yes |
| Routing by role and committee | No | No | No | Yes |
| Document tracking number issued in-system | No | No | No | Yes |
| Attendance per event with computed hours | No | No | No | Yes |
| Attendance entry approval | No | No | No | Yes |
| Leave filing with a recorded decision | No | Partly | No | Yes |
| Fund request with resolution and e-signature attached | Partly | No | Yes | Yes |
| Archive of decided requests | No | No | Partly | Yes |
| Pending counters per office | No | No | No | Yes |
| Bulk import from Excel | No | No | No | Yes |
| Council owns the data | Partly | No | Yes | Yes |
| No per-transaction cost | Yes | Yes | Yes | Yes |
| Maintainable by succeeding officers | Partly | No | Yes | Yes, through configuration |

The comparison shows the gap the Council was trying to close. The existing tools are good at one step each: a form service collects a submission, a chat thread carries a decision, a printed form holds a signature. None of them holds the request, the routing rule, the decision, and the report together, and none of them knows the Council's structure.

## 5.2 Development Methodology

```mermaid
gantt
    title DALUYAN Development Schedule (September 21 – November 29, 2026)
    dateFormat YYYY-MM-DD
    axisFormat %b %d
    section Requirements
    Client requirements gathering      :a1, 2026-09-21, 7d
    System planning                    :a2, 2026-09-28, 7d
    section Design
    Database design and development    :b1, 2026-10-05, 14d
    section Build
    Front-end and interface            :c1, 2026-10-19, 14d
    Back-end development               :c2, 2026-11-02, 14d
    section Delivery
    System integration and testing     :d1, 2026-11-16, 7d
    Finalization                       :d2, 2026-11-23, 7d
```

**Figure 5 Gantt Chart of the Project**

The proponents used the Waterfall model of the Systems Development Life Cycle (SDLC). In this model each phase is completed before the next one begins: requirements gathering, planning, database design, front-end development, back-end development, system integration and testing, and finalization.

The Gantt chart shows the schedule of the project, which runs for ten weeks from September 21, 2026 to November 29, 2026. Weeks 1 to 2 fall in September, weeks 3 to 6 in October, and weeks 7 to 10 in November. Each bar marks the period in which a task is active, and the tasks follow one another in sequence.

**Client Requirements Gathering (Week 1).** Interviews with the adviser, the Secretariat, the Finance Committee, and committee members to learn the four processes, their forms, and their rules.

**System Planning (Week 2).** Planning the scope, the roles and permissions, the transaction types, and the workspace structure.

**Database Design & Development (Weeks 3 to 4).** Designing the entity relationship diagram and creating the MySQL schema for officers, committees, roles, permissions, and the four request types.

**Frontend & Interface Development (Weeks 5 to 6).** Building the public directory, the member workspace, and the executive workspace, including the shared dialog module used for the request forms.

**Backend Development (Weeks 7 to 8).** Programming the authentication, the permission checks, the four review workflows, the imports, and the reporting.

**System Integration & Testing (Week 9).** Joining the modules together and testing the permission matrix, the review queues, the imports, and the reports for each role.

**Finalization (Week 10).** Fixing the remaining issues, preparing the documentation, and finishing the system for turnover.

Although the model is sequential, one deliberate exception was made: the permission matrix was designed in Week 2 and revisited in Weeks 7 and 8, because the interviews showed that the Council's rules are a product of its offices rather than of its forms. Designing the forms first and the permissions later would have produced four separate access rules instead of one.

## 5.3 New System

The new system replaces the four separate channels with one platform. Its business processes are described by the diagrams in this section, and each of them is a direct answer to a cause identified in Figure 1.

### 5.3.1 Entity Relationship Diagram

```mermaid
erDiagram
    ROLES ||--o{ USERS : "assigned to"
    ROLES ||--o{ ROLE_PERMISSIONS : "grants"
    PERMISSIONS ||--o{ ROLE_PERMISSIONS : "granted by"
    USERS ||--o{ USER_COMMITTEES : "belongs to"
    COMMITTEES ||--o{ USER_COMMITTEES : "includes"
    USERS ||--o{ DTN_REQUESTS : "files"
    COMMITTEES ||--o{ DTN_REQUESTS : "classified under"
    USERS ||--o{ DUTY_EVENTS : "creates"
    DUTY_EVENTS ||--o{ DUTY_EVENT_MEMBERS : "assigns"
    USERS ||--o{ DUTY_EVENT_MEMBERS : "assigned to"
    USERS ||--o{ DUTY_EVENT_LOGS : "logs"
    DUTY_EVENTS ||--o{ DUTY_EVENT_LOGS : "recorded against"
    USERS ||--o{ ATTENDANCE_RECORDS : "attends"
    USERS ||--o{ ATTENDANCE_ENTRY_REQUESTS : "raises"
    COMMITTEES ||--o{ LEAVE_REQUESTS : "classified under"
    USERS ||--o{ LEAVE_REQUESTS : "files"
    USERS ||--o{ FUND_REQUESTS : "submits"
    USERS ||--o{ LOGIN_ATTEMPTS : "attempts"

    USERS {
        int id PK
        string seed_key
        string name
        string email
        string role_key FK
        string position
        string directory_category
        int directory_order
        boolean directory_visible
        string password_hash
        boolean active
        datetime created_at
        datetime updated_at
    }
    ROLES {
        string role_key PK
        string label
        int dashboard_access
    }
    PERMISSIONS {
        string permission_key PK
        string description
    }
    ROLE_PERMISSIONS {
        string role_key FK
        string permission_key FK
    }
    COMMITTEES {
        string committee_key PK
        string full_title
        string tag_color
        string icon
    }
    USER_COMMITTEES {
        int user_id FK
        string committee_key FK
        boolean is_primary
    }
    DTN_REQUESTS {
        int id PK
        string request_code
        int requester_id FK
        string requester_email
        string requestor_name
        string requestor_classification
        string requestor_position
        string document_type
        string project_title
        string purpose
        boolean privacy_consent
        string status
        string assigned_dtn
        string remarks
        int reviewed_by FK
        datetime reviewed_at
        datetime created_at
    }
    DTN_SEQUENCES {
        int sequence_year PK
        int next_number
    }
    DUTY_EVENTS {
        int id PK
        string event_name
        date event_date
        string venue
        int created_by FK
        int updated_by FK
    }
    DUTY_EVENT_MEMBERS {
        int event_id FK
        int user_id FK
        int assigned_by FK
    }
    DUTY_EVENT_LOGS {
        int id PK
        int user_id FK
        string event_type
        string status
        string notes
        datetime event_timestamp
    }
    ATTENDANCE_RECORDS {
        int id PK
        int officer_id FK
        string event_name
        string venue
        string status
        datetime check_in_at
        datetime check_out_at
        decimal hours
        int logged_by FK
    }
    ATTENDANCE_ENTRY_REQUESTS {
        int id PK
        int officer_id FK
        string event_name
        string venue
        string duty_action
        int submitted_by FK
        string status
        int reviewed_by FK
        datetime created_at
        datetime reviewed_at
    }
    LEAVE_REQUESTS {
        int id PK
        int officer_id FK
        string committee_key FK
        date start_date
        date end_date
        string reason
        int submitted_by FK
        int reviewed_by FK
        datetime reviewed_at
        string review_remarks
        string status
        datetime created_at
    }
    FUND_REQUESTS {
        int id PK
        string request_code
        int submitter_id FK
        string submitter_email
        decimal total_amount
        string event_name
        string complete_event_name
        string project_head_name
        string project_head_position
        string resolution_file
        string esignature_file
        boolean privacy_consent
        string status
        string review_remarks
        int reviewed_by FK
        datetime reviewed_at
        string confirmation_email_status
        string notification_email_status
        datetime created_at
    }
    LOGIN_ATTEMPTS {
        int id PK
        string attempt_key
        datetime attempted_at
    }
```

**Figure 6 Entity Relationship Diagram (ERD) of the Proposed System**

The ERD shows the tables of the proposed database, their main attributes, and how they relate to one another.

**Identity and access.** `users` stores each officer with a seed key, name, institutional e-mail address, role, position, directory category and order, directory visibility, password hash, and an active flag. `roles` names the six operational roles and records whether the role reaches a workspace. `permissions` holds the twenty-two permission keys and their descriptions, and `role_permissions` resolves the many-to-many relationship between roles and permissions. `login_attempts` records the attempt key and time so repeated failures can be limited.

**Council structure.** `committees` holds the ten committees with their full titles, tag colours, and icons, which is what the directory, the activation tab, and the request pickers all read. `user_committees` resolves the many-to-many relationship between officers and committees and marks the primary committee of each officer.

**Document tracking.** `dtn_requests` holds the request code, the requester, the requestor's classification and position, the document type, the project title, the purpose, the consent, the status, the assigned tracking number, the Secretariat's remarks, and the reviewer with its timestamp. `dtn_sequences` holds one row per year with the next number to issue, which is what makes the tracking number unique and gap-free.

**Duty attendance.** `duty_events` holds the event name, date, venue, and who created or updated it. `duty_event_members` assigns officers to an event. `duty_event_logs` records each logged action against an event. `attendance_records` holds the attendance itself, with the event, the venue, the status, the check-in and check-out times, the computed hours, and the officer who logged it. `attendance_entry_requests` holds an entry raised for an officer by someone else, with the duty action, the submitter, the status, and the reviewer, so that a peer-filed entry waits for approval instead of being recorded directly.

**Leave.** `leave_requests` holds the officer, the committee, the date range, the reason, the submitter, the reviewer, the time of the decision, the remarks, and the status.

**Fund requests.** `fund_requests` holds the request code, the submitter, the amount, the event, the complete event name, the project head and position, the resolution file, the e-signature file, the consent, the status, the review remarks and reviewer, and the delivery state of the confirmation and notification e-mails.

**Relationships.** One role is assigned to many officers, and one role grants many permissions. One officer belongs to one or more committees, and one committee includes many officers. One officer files many DTN requests, and a DTN request is classified under one committee. One officer creates many events, one event assigns many officers, and one officer may be assigned to many events. One event has many logs. One officer has many attendance records and may raise many attendance entry requests. One committee is the subject of many leave requests, and one officer files many leaves. One officer submits many fund requests.

Two design decisions are worth noting. First, the reviewer of every request is stored as a reference to `users` together with the time and the remarks, which is what allows the system to answer "who decided, when, and why" without reading a chat thread. Second, a request is never deleted when it is decided; it changes status and moves out of the pending query, so the record survives the academic year in which it was filed.

### 5.3.2 Context Diagram

```mermaid
graph LR
    C["Council Officer<br/>requestor"]
    P(("0<br/>DALUYAN<br/>SSC Unified<br/>Internal Mechanism"))
    S["Secretariat / CommAIRS"]
    F["Finance Committee / CommFIMA"]
    A["Adviser and<br/>Higher Executives"]
    V["Public visitor"]
    M["Mail transport<br/>(configured sender)"]
    C -->|"credentials, request form,<br/>attendance, leave,<br/>fund request"| P
    P -->|"status, tracking number,<br/>decision, counters"| C
    V -->|"page request"| P
    P -->|"published directory of<br/>adviser, executives, committees"| V
    S -->|"tracking number, remarks,<br/>attendance approval"| P
    P -->|"pending DTN and attendance<br/>queues, weekly report"| S
    F -->|"release or reject,<br/>remarks"| P
    P -->|"fund request queue,<br/>amounts and files"| F
    A -->|"decisions, event schedules,<br/>account activation"| P
    P -->|"all queues, records,<br/>archive, reports"| A
    P -->|"confirmation and<br/>release notices"| M
```

**Figure 7 Context Diagram of the Proposed System**

The context diagram presents DALUYAN as a single process with five external entities. The four disconnected channels of the existing system are replaced by one platform, and a fifth entity, the public visitor, is added because the Council's directory is now published from the same database.

**Council Officer to system.** Credentials, the DTN request form, the attendance entry, the leave, and the fund request with its resolution and e-signature.

**System to Council Officer.** The status of each request, the assigned tracking number, the decision with its remarks, and the pending counters of the officer's office.

**Public visitor to system.** A page request for the landing page. The visitor is not authenticated and receives only what is declared visible in the directory.

**Secretariat / CommAIRS to system.** The tracking number, the remarks, and the attendance approvals.

**System to Secretariat / CommAIRS.** The pending DTN and attendance queues and the consolidated weekly report.

**Finance Committee / CommFIMA to system.** The release or rejection of a fund request with its remarks.

**System to Finance Committee / CommFIMA.** The fund request queue with the amount, the activity, the project head, and the attached files.

**Adviser and Higher Executives to system.** Decisions, event schedules, and the activation of officer accounts.

**System to Adviser and Higher Executives.** Every queue, the records, the archive, and the reports, because their office carries council-wide oversight.

**System to mail transport.** The confirmation and release notices, sent through the configured sender, with the delivery state recorded.

Compared with Figure 2, each office now exchanges data with a store that all of them share, and the requestor receives the status of a request without asking anyone.

### 5.3.3 Diagram 0

```mermaid
graph TD
    C["Council Officer"]
    S["Secretariat / CommAIRS"]
    F["Finance Committee / CommFIMA"]
    A["Adviser / Higher Executives"]
    D1[("D1 Officers, roles,<br/>permissions, committees")]
    D2[("D2 DTN requests<br/>and sequence")]
    D3[("D3 Events, assignments,<br/>attendance")]
    D4[("D4 Leave requests")]
    D5[("D5 Fund requests")]
    P1["1.0 Authenticate and<br/>Authorize"]
    P2["2.0 File Requests"]
    P3["3.0 Review DTN<br/>Requests"]
    P4["4.0 Record and Approve<br/>Attendance"]
    P5["5.0 Review Leave<br/>Requests"]
    P6["6.0 Review Fund<br/>Requests"]
    P7["7.0 Report, Archive and<br/>Administer"]
    C -->|"credentials"| P1
    D1 -->|"role, committee<br/>assignments"| P1
    P1 -->|"access profile,<br/>permissions"| C
    C -->|"DTN request form"| P2
    C -->|"attendance entry"| P2
    C -->|"leave form"| P2
    C -->|"fund request"| P2
    P2 -->|"new DTN request"| P3
    P2 -->|"new attendance entry"| P4
    P2 -->|"new leave"| P5
    P2 -->|"new fund request"| P6
    P3 -->|"request with status,<br/>assigned number"| D2
    S -->|"tracking number,<br/>remarks"| P3
    D2 -->|"pending DTN queue"| S
    P3 -->|"release notice"| C
    A -->|"event schedule"| P4
    P4 -->|"event, assignment,<br/>attendance record"| D3
    A -->|"attendance approval"| P4
    D3 -->|"pending entries,<br/>weekly record"| S
    P5 -->|"leave with status"| D4
    A -->|"leave decision"| P5
    D4 -->|"pending leaves"| S
    P6 -->|"fund request with<br/>review state"| D5
    F -->|"release or reject"| P6
    D5 -->|"pending fund queue"| A
    D2 -->|"requests, decisions"| P7
    D3 -->|"attendance records"| P7
    D4 -->|"leave records"| P7
    D5 -->|"fund records"| P7
    D1 -->|"roster and access"| P7
    P7 -->|"counters, weekly report,<br/>committee report"| S
    P7 -->|"archive, records,<br/>account activation"| A
    P7 -->|"status and history"| C
```

**Figure 8 Diagram 0 (Level 0 Data Flow Diagram) of the Proposed System**

Diagram 0 breaks DALUYAN into seven processes and five data stores.

**1.0 Authenticate and Authorize.** Takes the officer's credentials, reads the role and committee assignments from D1, and returns the access profile and the permission set that the rest of the system evaluates. Every later process depends on this one, which is why the permission check is centralized rather than repeated in each form.

**2.0 File Requests.** Takes the DTN request form, the attendance entry, the leave form, and the fund request from the officer, validates them, and passes each one to the process that owns it. This is the single entry point that replaces the four channels of the existing system.

**3.0 Review DTN Requests.** Receives a new request, presents the pending queue to the Secretariat, takes the tracking number and the remarks, and writes the request with its status and assigned number to D2. The tracking number is drawn from the sequence store so that two reviewers cannot issue the same one.

**4.0 Record and Approve Attendance.** Receives the event schedule from the adviser and higher executives and the attendance entry from the officer, writes the event, the assignment, and the attendance record to D3, and passes the entries that require approval to the approving office. It returns the approval or rejection and, when approved, the record becomes part of the weekly attendance.

**5.0 Review Leave Requests.** Receives a new leave, writes it to D4 with its status, and presents pending leaves to the reviewing office. The decision, its author, and its remarks are written back to the same record.

**6.0 Review Fund Requests.** Receives a new fund request with its resolution and e-signature, writes it to D5, and presents the pending queue with the amounts already requested, released, and rejected. The release or rejection and its remarks are written back, and a notification is issued.

**7.0 Report, Archive and Administer.** Reads D1 to D5 and produces the counters, the consolidated weekly attendance report, the per-committee report, the records, and the archive. It also carries the administrative actions: account activation, role and permission assignment, and committee assignment.

**Data stores.** D1 Officers, roles, permissions, and committees; D2 DTN requests and the tracking number sequence; D3 Events, assignments, and attendance; D4 Leave requests; D5 Fund requests.

Unlike the existing system, all four transaction types are written to stores that the reporting process reads directly, so the weekly report is a query rather than a retyping task, and the archive exists because a decided request changes status instead of being discarded.

### 5.3.4 Flow Chart

```mermaid
flowchart TD
    A([START]) --> B["Officer opens DALUYAN"]
    B --> C{"Signed in?"}
    C -->|"No"| D["Sign in with institutional<br/>account and password"]
    D --> E{"Credentials<br/>valid?"}
    E -->|"No, attempts<br/>remain"| D
    E -->|"No, attempts<br/>exhausted"| F["Sign-in blocked;<br/>contact administrator"]
    F --> Z([END])
    E -->|"Yes"| G["Load access profile:<br/>role, permissions,<br/>committee assignments"]
    C -->|"Yes"| G
    G --> H{"Workspace for<br/>this role?"}
    H -->|"Member"| I["Member workspace"]
    H -->|"Executive or adviser"| J["Executive workspace"]
    I --> K{"What is the<br/>officer filing?"}
    J --> K
    K -->|"DTN request"| L["Complete the DTN form:<br/>classification, position,<br/>document type, title,<br/>purpose, consent"]
    L --> M{"Valid and<br/>consented?"}
    M -->|"No"| L
    M -->|"Yes"| N["Generate request code;<br/>status PENDING"]
    N --> O["Secretariat reviews<br/>the pending queue"]
    O --> P{"Submission<br/>complete?"}
    P -->|"No"| Q["Reject with a reason"]
    P -->|"Yes"| R["Assign the next tracking<br/>number and write remarks"]
    R --> S["Status RELEASED;<br/>notify the requestor"]
    Q --> T["Status REJECTED;<br/>notify the requestor"]
    K -->|"Attendance"| U["Select event or duty<br/>schedule and log the entry"]
    U --> V{"Logged for<br/>self or a peer?"}
    V -->|"Self, permitted"| W["Write the attendance<br/>record directly"]
    V -->|"Peer"| X["Create an attendance<br/>entry request"]
    X --> Y["Approving office<br/>approves or rejects"]
    W --> AA["Compute hours;<br/>include in weekly report"]
    Y -->|"Approved"| AA
    Y -->|"Rejected"| AB["Return to the officer<br/>with remarks"]
    K -->|"Leave"| AC["Complete the leave form:<br/>dates, committee, reason"]
    AC --> AD["Reviewing office<br/>decides with remarks"]
    AD --> AE{"Approved?"}
    AE -->|"Yes"| AF["Status APPROVED;<br/>archived"]
    AE -->|"No"| AG["Status REJECTED;<br/>archived"]
    K -->|"Fund request"| AH["Complete the fund form:<br/>amount, activity, project<br/>head, resolution,<br/>e-signature, consent"]
    AH --> AI["Generate request code;<br/>status PENDING"]
    AI --> AJ["Finance Committee or<br/>oversight office reviews"]
    AJ --> AK{"Released?"}
    AK -->|"Yes"| AL["Status RELEASED;<br/>notify the submitter"]
    AK -->|"No"| AM["Status REJECTED with<br/>remarks; notify the submitter"]
    AA --> AN["Queue counters and<br/>reports update"]
    AF --> AN
    AG --> AN
    AL --> AN
    AM --> AN
    S --> AN
    T --> AN
    AB --> AN
    AN --> Z
```

**Figure 9 Flow Chart of the Proposed System**

The flow chart follows the process from opening DALUYAN to the updating of the reporting counters.

**Sign-in and authorization.** The officer opens the system. A signed-in officer skips the credential step; a guest is asked to sign in, and repeated failures eventually block the attempt. Once the credentials are accepted, the system loads the access profile, which holds the role, the permissions, and the committee assignments. The profile decides whether the officer lands in the member workspace or the executive workspace, and it decides which actions are available afterwards.

**Document tracking path.** The officer completes the form with the classification, position, document type, project title, purpose, and consent. An invalid or unconsented form returns to the form. A valid submission receives a request code and the status PENDING. The Secretariat reviews the pending queue; an incomplete submission is rejected with a reason, and a complete one receives the next tracking number and the remarks, is marked RELEASED, and generates the release notice.

**Attendance path.** The officer selects the event or duty schedule and logs the entry. If the entry is for themselves and their assignment permits it, the record is written directly and the hours are computed. If the entry is for a peer, an attendance entry request is created instead, and the approving office approves or rejects it; an approval writes the record and a rejection returns it to the officer with remarks.

**Leave path.** The officer completes the leave form with the dates, the committee, and the reason. The reviewing office decides with remarks, and either decision archives the request.

**Fund request path.** The officer completes the fund form with the amount, the activity, the project head, the resolution, the e-signature, and the consent. The submission receives a request code and the status PENDING. The Finance Committee or an oversight office reviews it; a release marks it RELEASED and notifies the submitter, and a rejection requires remarks.

All paths end at the counters and the reports, which is the point of the design: the same transaction that was once written three times now updates one record and one report.

### 5.3.5 Use Case Diagram

```mermaid
graph LR
    Customer(("Council Officer"))
    Reviewer(("Reviewing Office<br/>Secretariat, Finance<br/>Committee, Adviser"))
    Admin(("Administrator"))
    subgraph SYS["DALUYAN"]
        U1(["Sign in and<br/>load access profile"])
        U2(["View directory"])
        U3(["File DTN request"])
        U4(["Track DTN request<br/>and read the number"])
        U5(["Log attendance"])
        U6(["Submit attendance entry<br/>for approval"])
        U7(["File leave of absence"])
        U8(["Submit fund request"])
        U9(["View own history<br/>and counters"])
        U10(["Review DTN request<br/>and release number"])
        U11(["Approve or reject<br/>attendance entry"])
        U12(["Approve or reject<br/>leave"])
        U13(["Release or reject<br/>fund request"])
        U14(["Manage event<br/>schedules"])
        U15(["Import from<br/>Excel workbook"])
        U16(["Read weekly and<br/>committee reports"])
        U17(["Read the archive<br/>of decided requests"])
        U18(["Activate accounts and<br/>maintain committee<br/>assignments"])
    end
    Customer --> U1
    Customer --> U2
    Customer --> U3
    Customer --> U4
    Customer --> U5
    Customer --> U6
    Customer --> U7
    Customer --> U8
    Customer --> U9
    Reviewer --> U1
    Reviewer --> U10
    Reviewer --> U11
    Reviewer --> U12
    Reviewer --> U13
    Reviewer --> U14
    Reviewer --> U15
    Reviewer --> U16
    Reviewer --> U17
    Admin --> U1
    Admin --> U18
    Admin --> U16
    Admin --> U17
    U3 -.->|"include"| U1
    U8 -.->|"include"| U1
    U10 -.->|"extend"| U17
    U12 -.->|"extend"| U17
    U13 -.->|"extend"| U17
```

**Figure 10 Use Case Diagram of the Proposed System**

The use case diagram shows what each actor can do inside the system boundary. Three actors are modelled: the Council Officer, the Reviewing Office, and the Administrator, and all three pass through the shared sign-in use case, which decides which functions each of them can reach. The same officer may act as more than one actor; a Committee Head, for example, is both a Council Officer and part of a Reviewing Office.

**Council Officer use cases.** Sign in and load access profile; view directory; file a DTN request; track a DTN request and read the assigned number; log attendance; submit an attendance entry for approval; file a leave of absence; submit a fund request; view own history and pending counters.

**Reviewing Office use cases.** Review a DTN request and release the tracking number; approve or reject an attendance entry; approve or reject a leave; release or reject a fund request; manage event schedules; import records from an Excel workbook; read the weekly and per-committee reports; read the archive of decided requests.

**Administrator use cases.** Activate accounts and maintain committee assignments, read the reports, and read the archive.

The customer-side use cases cover the whole journey of a request, from filing to receiving the decision. The reviewing use cases cover the work behind it, and each of them extends the archive, because a decided request is archived rather than deleted.

### 5.3.6 HIPO Chart

```mermaid
graph TD
    ROOT["0.0 DALUYAN<br/>SSC Unified Internal Mechanism"]
    M1["1.0 Identity and Access"]
    M2["2.0 Directory"]
    M3["3.0 Document Tracking"]
    M4["4.0 Duty Attendance"]
    M5["5.0 Leave of Absence"]
    M6["6.0 Fund Requests"]
    M7["7.0 Reports and Archive"]
    M8["8.0 Administration"]
    ROOT --> M1
    ROOT --> M2
    ROOT --> M3
    ROOT --> M4
    ROOT --> M5
    ROOT --> M6
    ROOT --> M7
    ROOT --> M8
    M1 --> M1a["1.1 Sign in"]
    M1 --> M1b["1.2 Load permissions<br/>and committee scope"]
    M1 --> M1c["1.3 Limit failed<br/>attempts"]
    M1 --> M1d["1.4 Sign out"]
    M2 --> M2a["2.1 Read adviser and<br/>higher executives"]
    M2 --> M2b["2.2 Read committees<br/>and officers"]
    M2 --> M2c["2.3 Honour directory<br/>visibility"]
    M3 --> M3a["3.1 File DTN request"]
    M3 --> M3b["3.2 Validate document<br/>type and consent"]
    M3 --> M3c["3.3 Generate request code"]
    M3 --> M3d["3.4 Issue tracking number<br/>from the sequence"]
    M3 --> M3e["3.5 Release or reject<br/>with remarks"]
    M4 --> M4a["4.1 Create or import<br/>event schedule"]
    M4 --> M4b["4.2 Assign officers<br/>to an event"]
    M4 --> M4c["4.3 Log attendance"]
    M4 --> M4d["4.4 Raise entry request<br/>for a peer"]
    M4 --> M4e["4.5 Approve or reject<br/>entry requests"]
    M4 --> M4f["4.6 Compute hours"]
    M5 --> M5a["5.1 File leave"]
    M5 --> M5b["5.2 Validate dates<br/>and committee"]
    M5 --> M5c["5.3 Approve or reject<br/>with remarks"]
    M5 --> M5d["5.4 Archive decided leave"]
    M6 --> M6a["6.1 Submit fund request<br/>with files"]
    M6 --> M6b["6.2 Generate request code"]
    M6 --> M6c["6.3 Summarize amounts"]
    M6 --> M6d["6.4 Release or reject<br/>with remarks"]
    M6 --> M6e["6.5 Notify and record<br/>delivery state"]
    M7 --> M7a["7.1 Count pending<br/>requests"]
    M7 --> M7b["7.2 Weekly consolidated<br/>attendance report"]
    M7 --> M7c["7.3 Committee and<br/>officer records"]
    M7 --> M7d["7.4 Archive decided<br/>requests"]
    M8 --> M8a["8.1 Activate or<br/>deactivate accounts"]
    M8 --> M8b["8.2 Assign roles and<br/>permissions"]
    M8 --> M8c["8.3 Maintain committee<br/>assignments"]
    M8 --> M8d["8.4 Import records<br/>from Excel"]
```

**Figure 11 HIPO Chart of the Proposed System**

The HIPO (Hierarchy plus Input-Process-Output) chart decomposes DALUYAN into eight main modules, each of which matches a process in Diagram 0 or a shared service that several processes use.

**1.0 Identity and Access.** Sign in, load permissions and the committee scope, limit failed attempts, sign out. *Input:* institutional account and password. *Output:* access profile, permission set, session token.

**2.0 Directory.** Read the adviser and higher executives, read the committees and their officers, honour directory visibility. *Input:* officer records. *Output:* the published directory.

**3.0 Document Tracking.** File a request, validate the document type and the consent, generate the request code, issue the tracking number from the sequence, release or reject with remarks. *Input:* the request form and the Secretariat's decision. *Output:* the released request with its number, or the rejection with its reason.

**4.0 Duty Attendance.** Create or import an event schedule, assign officers, log attendance, raise an entry request for a peer, approve or reject entry requests, compute hours. *Input:* the schedule, the entry, and the approval. *Output:* the attendance record and its hours.

**5.0 Leave of Absence.** File a leave, validate the dates and the committee, approve or reject with remarks, archive the decided leave. *Input:* the leave form and the decision. *Output:* the decided leave with its reason.

**6.0 Fund Requests.** Submit a request with its files, generate the request code, summarize the amounts, release or reject with remarks, notify and record the delivery state. *Input:* the fund form with the resolution and e-signature, and the decision. *Output:* the decided request with its totals and its notification state.

**7.0 Reports and Archive.** Count the pending requests, produce the weekly consolidated attendance report, produce the committee and officer records, and hold the archive. *Input:* the four data stores. *Output:* counters, reports, and the archive.

**8.0 Administration.** Activate or deactivate accounts, assign roles and permissions, maintain committee assignments, and import records from Excel. *Input:* the administrator's changes and the workbooks. *Output:* the updated roster and access matrix, and the import results.

The chart gives a top-down view of the program structure and shows which function belongs to which module, which guided how the controllers, the shared helpers, and the views were organized, and how the system was tested.

### 5.3.7 System Architecture

```mermaid
graph TB
    subgraph CLIENT["Client"]
        B1["Computer browser"]
        B2["Mobile browser"]
    end
    subgraph FRONT["Front end"]
        F1["Public landing page"]
        F2["Member workspace"]
        F3["Executive workspace"]
        F4["Shared request dialog"]
        F5["brand.css design system"]
    end
    subgraph APP["Application server (PHP 8 / CodeIgniter 4)"]
        R["Routes"]
        FL["Filters: auth, guest,<br/>executive"]
        CTRL["Controllers: Home, Auth,<br/>Dashboard, Executive,<br/>FundRequests, Api"]
        SVC["Shared helpers:<br/>permissions, workspace scope,<br/>request counters"]
        API["JSON API:<br/>session, workspace, dtn,<br/>duty, leave, imports,<br/>reviews"]
    end
    subgraph DATA["Data layer"]
        DB[("MySQL: daluyan_uim")]
        FS[("writable/uploads:<br/>resolutions and e-signatures")]
        SESS[("writable/session:<br/>server-side sessions")]
    end
    subgraph EXT["External services"]
        MAIL["Mail transport"]
        SJS["SheetJS (browser)<br/>Excel parsing"]
        CDN["Font and icon CDN"]
    end
    B1 --> F1
    B2 --> F1
    B1 --> F2
    B2 --> F2
    B1 --> F3
    B2 --> F3
    F1 --> R
    F2 --> R
    F3 --> R
    F4 --> API
    F5 -.-> B1
    F5 -.-> B2
    R --> FL
    FL --> CTRL
    FL --> API
    CTRL --> SVC
    API --> SVC
    SVC --> DB
    CTRL --> DB
    API --> FS
    CTRL --> SESS
    API --> MAIL
    F2 -.-> SJS
    F3 -.-> SJS
    B1 -.-> CDN
    B2 -.-> CDN
```

**Figure 12 System Architecture of the Proposed System**

The system architecture shows how the parts of the system are deployed and how they communicate.

**Clients.** Officers reach DALUYAN through a web browser on a computer or a phone. A public visitor reaches only the landing page. Requests travel over HTTPS, and the interactive parts use `fetch` calls that return JSON.

**Front end.** Built with HTML5, CSS3, and JavaScript, with a single design system that carries the Council's colours and typography across the public directory, the member workspace, and the executive workspace. The request forms live in one shared dialog module that is mounted by both workspaces, so the DTN, attendance, leave, and fund forms exist once and behave identically wherever they are opened. Excel workbooks are parsed in the browser, which keeps the server free of a zip extension and lets the importer show per-row errors before anything is written.

**Application server.** Runs PHP 8 with CodeIgniter 4 in an MVC arrangement. `Routes.php` declares the public pages, the member dashboard, the executive workspace, and the JSON API. Requests pass through the filters `guest`, `auth`, and `executive`, which redirect an unauthenticated visitor, a signed-in officer away from the guest pages, and a non-executive away from the executive workspace. Controllers handle the pages and the API actions. A shared helper layer resolves the signed-in officer, the effective permissions, the workspace scope, and the pending counters, so that the rule that decides what an officer may see is written once instead of in each controller.

**Data layer.** A MySQL database named `daluyan_uim` holds the seventeen tables described in Section 5.3.1. The fund request files are stored under `writable/uploads` with their original names recorded in the database, and sessions are stored server-side under `writable/session`, which keeps the officer's identity and the cross-site request forgery token out of the browser's reach except for the session identifier.

**External services.** The mail transport sends the DTN confirmation and release notices and the fund request notifications, through the configured sender address; when mail is unavailable the delivery state is recorded instead of assumed. SheetJS runs in the browser for the imports. The icon set and the typeface are loaded from a CDN.

**Deployment.** The public directory is served from `public/`, which is the only directory exposed by the web server. The application reads its database credentials from the process environment or a protected environment file, so the credentials do not live in the repository. The deployment assumes an Apache host with URL rewriting, PHP 8.2 or later, and a MySQL database, which is the profile of the shared hosting described in Appendix H.

<div style="page-break-after: always;"></div>

# 6. SYSTEM FEATURES, LIMITATIONS AND FUTURE ENHANCEMENT

## 6.1 System Features

The features of DALUYAN bring the four recurring transactions of the Council into one platform reached through a web browser, so nothing has to be installed and no officer has to keep a personal copy of a record.

**Public directory.** The landing page publishes the adviser, the President, the Vice President for Internal Affairs, and the Vice President for External Affairs, and then the ten committees with their officers, positions, and institutional e-mail addresses. The directory is read live from the database, so a change to the roster appears without editing a page. Officers whose records are declared not visible are excluded from the public view while remaining in the system.

**Single sign-in with permission-aware workspaces.** Officers sign in with their institutional account. The system resolves the role, the permissions, and the committee assignments, and then sends the officer to the workspace their role reaches. A committee member lands in the member workspace; a committee head or co-head reaches the same workspace with review actions on their own committee; the adviser and higher executives reach the executive workspace, where every queue is visible regardless of committee.

**Document tracking.** An officer files a DTN request for any of the twelve official document types, declares the requestor classification and position, states the project title and purpose, and affirms the consent required by the Data Privacy Act of 2012. The submission receives a unique request code, and the tracking number is issued from a per-year sequence when the Secretariat reviews it, together with the remarks reserved for the Secretariat's use. A released request shows its number to the requestor, and a rejection shows its reason. Both decisions trigger a notification whose delivery state is recorded.

**Duty attendance.** Authorized offices create event schedules with the name, date, and venue, and assign officers to them. Officers log their attendance against an event and a duty action, and the system computes the hours from the check-in and check-out times. An entry logged for a peer does not become a record immediately: it becomes an attendance entry request, which the approving office approves or rejects with remarks. This is what stops an officer from silently recording attendance for somebody who was not there.

**Leave of absence.** An officer files a leave with a date range, a committee, and a reason, and the reviewing office approves or rejects it with remarks. The reviewer and the time of the decision are stored with the request, and the decided leave moves to the archive so the pending queue stays a work list.

**Fund requests.** A committee or project head submits a fund request with the total amount, the activity, the complete event name, the project head and position, the resolution file, the e-signature file, and the consent. The Finance Committee, a Finance Officer, or an office with council-wide oversight releases or rejects it, and a rejection requires remarks. The queue shows the amounts awaiting release, already released, and already rejected, and the confirmation and notification e-mails record whether they were delivered.

**Counters and queues.** The dashboard and the navigation show how many requests are pending for the signed-in officer's office, so the queue is visible before it is opened. The counters are resolved on the server, which means an officer cannot see a request count they are not entitled to see.

**Bulk entry.** DTN requests, duty attendance, leaves, event schedules, and fund requests can be imported from an Excel workbook. The templates are generated in the browser from the same field definitions the importer uses, the workbook is parsed on the client, and every rejected row is reported with its reason rather than being skipped silently.

**Records and archive.** Every decided request is archived rather than deleted, so the Council can answer what was filed, what was decided, when, and by whom. The records views expose the officer directory, the committee structure, and the account activation state to the offices entitled to see them.

**Reporting.** The consolidated weekly attendance report and the per-committee reports are produced from stored records, which is the difference between a report and a retyping task.

Taken together, these features answer the causes identified in Figure 1: one record replaces three, routing is decided by permission rather than by memory, the decision stays with its request, and the report is a query.

## 6.2 Limitations

The system has certain limitations even though it covers the Council's recurring needs.

**Organizational scope.** DALUYAN serves one council on one campus. It has no multi-tenant separation, so running it for a second council or campus would require a separate installation and a separate database.

**Numbering.** The tracking number is issued from a sequence table that the system controls. It is unique and gap-free within the installation, but it is not coordinated with a university-wide numbering authority, and a number issued outside the system would not be visible to it.

**Attendance is recorded, not verified.** The system treats the officer who logs an entry and the office that approves it as the source of truth. It cannot confirm that a person was physically present, and it does not read a device, a badge, or a code at the venue. The approval step reduces the risk of a fabricated entry, but it does not eliminate it.

**Documents are tracked, not stored.** A DTN request records the document's identity, its type, and its purpose, but the document itself continues to circulate outside the system. The fund request is the only transaction with attached files, and those are limited to the resolution and the e-signature.

**No financial processing.** A fund request is routed and decided, not paid. The release of funds remains with the Finance Office's own process, and the system does not reconcile a release against a disbursement.

**E-mail delivery.** Notifications depend on PHP's `mail()` and on the host's configuration. When mail is unavailable the request still succeeds and the delivery state is recorded, but the requestor will not receive the notice until it is retried.

**Fixed rules, configured data.** The permission matrix and the committee structure are data, so they can change without a code change. The rules themselves, however, are the Council's; a genuinely new kind of request, for example a request that needs three approvers in sequence, would require development rather than configuration.

**Account recovery.** The system does not implement a self-service password reset. Recovery is an administrative action, which is acceptable for a body of this size but would not scale to a much larger organisation.

## 6.3 Future Enhancements

**Multi-student-body and multi-campus support.** Adding an organisation or campus reference to the directory, the committees, and the request tables would let one installation serve several councils while keeping their records separate, which is the change that would make the system reusable by other colleges.

**Notifications beyond e-mail.** Adding in-app notifications and, where the university permits it, SMS or push messages would tell an officer that a request has been decided without requiring them to open the dashboard.

**Password recovery and institutional sign-in.** Integrating the university's single sign-on, or at least a verification-code flow for password recovery, would remove the administrative burden of account recovery and match the constraint the DTN specification already states: the requestor must be an authenticated holder of an institutional account.

**Document storage with versioning.** Storing the tracked document alongside its DTN, with a version history and an access log, would let the Secretariat answer "which version was released" without asking the requestor to send the file again.

**Attendance verification.** A rotating event code, a QR check-in at the venue, or a geofenced check-in would turn attendance from a recorded claim into a verified event, and would make the approval step a confirmation rather than an assertion.

**Analytics beyond the current counters.** The counters already answer "what is pending". A comparison of requests per committee per month, the median turnaround from filing to decision, and a list of requests that exceeded the Council's response time would let the adviser and the higher executives manage the process rather than only read it.

**Exportable reports.** Exporting the weekly attendance report, the committee report, and the request history to PDF or Excel would replace the last manual step, which is copying figures out of a web page.

**A configuration screen for the permission matrix.** The matrix is already data, but it is edited through the database. A guarded administrative screen would let the succeeding officers adjust the roles and permissions without touching SQL.

**Sequence reconciliation.** A report that reconciles the sequence table against the issued tracking numbers would let the Secretariat prove that no number was skipped or duplicated during a year.

<div style="page-break-after: always;"></div>

# 7. SUMMARY

This document presented the analysis, requirements, and design of the Web-Based Supreme Student Council Unified Internal Mechanism, DALUYAN, for the Supreme Student Council of Batangas State University ARASOF-Nasugbu Campus.

The study started from the Council's existing process, in which four recurring transactions were handled through four separate channels. Document Tracking Number requests were accomplished on a form and numbered in the Secretariat's logbook. Attendance was signed on sheets that had to be consolidated by hand. Leaves of absence were raised through private messages and kept in the conversation. Fund requests were prepared as printed budgets and resolutions whose figures were re-added by the Finance Committee. The Council's own technical specification for the DTN form confirmed that the rules were already written down, including the twelve document types, the three requestor classifications, and the consent required by the Data Privacy Act of 2012; what did not exist was a system to enforce them.

Following the Systems Analysis and Design (SAD) approach, the proponents organized the causes of these problems in a fishbone diagram under six categories: method, people, records, technology, data integrity, and service. They modelled the existing process with a context diagram, a Diagram 0, and a flow chart (Section 3), then defined the functional, user, input, output, and control requirements (Section 4). The work was scheduled over ten weeks, from September 21 to November 29, 2026 (Section 5.2).

The proposed system replaces the four channels with one web platform that both the officers and the reviewing offices use. Its design is documented through an entity relationship diagram of seventeen tables, a context diagram, a level 0 data flow diagram with seven processes and five data stores, a flow chart, a use case diagram, a HIPO chart of eight modules, and a system architecture (Section 5.3). It is built on CodeIgniter 4 with PHP 8 and MySQL, served from a single public directory, and deployed on ordinary shared hosting.

The central design decision is that routing is data. Every action is checked against the officer's role and committee assignments, and the adviser and higher executives hold council-wide oversight. That single rule replaces four separate access rules and survives the annual change of officers, because the matrix is stored in the database rather than written into the code.

Officers can file a DTN request for any of the twelve document types and see the assigned number and the Secretariat's remarks; log attendance at events and duty assignments, or raise an entry for a peer that an approving office must decide; file a leave and read how it was decided; and submit a fund request with its resolution and e-signature and follow it to release or rejection. The Secretariat, the Finance Committee, the adviser, and the higher executives receive the corresponding queues, with the pending counts visible on the dashboard, and every decision records its author, its timestamp, and its remarks (Section 6.1).

The system also has limitations (Section 6.2). It serves one council on one campus, its tracking numbers are internal to the installation, attendance is recorded rather than verified, documents are tracked but not stored, and fund requests are decided but not paid. Section 6.3 proposes enhancements for these limits, such as multi-organisation support, institutional sign-in, document storage with versioning, attendance verification, and exportable analytics. The conclusions drawn from the study and the recommendations that follow from them are presented in Sections 8 and 9.

<div style="page-break-after: always;"></div>

# 8. CONCLUSIONS

Based on the analysis and design conducted, the proponents conclude that DALUYAN is a workable solution to the challenges encountered in the Council's existing document tracking, attendance, leave, and fund request processes. The study highlighted a consistent set of problems: the same transaction was recorded more than once, the decision was stored separately from the request, routing depended on who was told, and the Council's reports were retyped from paper. These challenges showed the need for one centralised record that the Council controls.

The proposed system gives the officers one workspace in which a request is filed once and stays visible, with its status, its decision, and its reason. It gives the reviewing offices a work list rather than an inbox: the Secretariat sees the pending DTN requests and assigns the tracking number from a sequence, the approving office sees the attendance entries that were raised for someone else and decides on them, and the Finance Committee sees the fund requests with their amounts, resolutions, and e-signatures in one record. It gives the adviser and the higher executives council-wide visibility, because their office is responsible for the Council as a whole and not for one committee.

The permission model is the part of the design with the longest life. Because the roles, the permissions, and the committee assignments are data, the system can be handed to a new set of officers at the start of each academic year by updating records rather than by rewriting code, and the rule that decides who may act on which request is written once instead of being repeated in every form.

The records the system keeps are also the part with the most lasting value. A decided request is archived rather than deleted, and every decision carries its author, its timestamp, and its remarks. That is the difference between a Council that can answer a question about a past resolution and one that has to rely on an officer's memory, and it is the property that outlasts the officers themselves.

Although the system is a clear improvement, it comes with limitations that the Council should not overlook: it serves one council on one campus, its numbering is internal, its attendance is recorded rather than verified, its documents are tracked but not stored, its fund requests are decided but not paid, and its notifications depend on the host's mail configuration. These constraints are not defects of the analysis; they mark the boundary of what the Council asked for and what a student project can responsibly claim.

Overall, the proponents conclude that DALUYAN addresses the identified operational problems by providing a centralised platform for document tracking, attendance, leave, and fund request handling, with role-based routing, recorded decisions, and reporting that does not have to be retyped. Its implementation is expected to improve the organisation and accountability of the Council's internal processes while giving its officers a clearer and more convenient way to transact with it.

<div style="page-break-after: always;"></div>

# 9. RECOMMENDATIONS

Based on the findings and conclusions of this study, the proponents offer the following recommendations to the Supreme Student Council, to the future developers of the system, and to the researchers who may build on this work.

**For the Council and its officers.** The system should be adopted with a short transition period in which the manual forms and DALUYAN run side by side, so that the Secretariat and the Finance Committee can compare the two records before the system becomes the only channel. Before that period begins, the officer roster, the committee assignments, and the role of every officer should be reviewed and corrected, because the system routes by those records: an officer assigned to the wrong committee will see the wrong queue. The Secretariat and the Finance Committee should agree in writing on their response times, since the DTN specification already sets twenty-four hours for a DTN review and the other queues have no stated limit. Every reviewing office should write remarks that the requestor can act on, particularly when rejecting a request, because the remarks are the only explanation the requestor will receive.

**For the annual turnover.** The succeeding set of officers should be oriented on the system before they take office, with the User's Manual (Appendix E) as the reference and the archive as the working example. The outgoing officers should hand over the roster, the committee assignments, and the open queues explicitly, and the incoming administrator should verify that no request is left pending across the turnover. Since the permission matrix is data, changing it is a configuration task; it should be changed deliberately, and the change should be recorded, rather than adjusted casually whenever a request cannot be seen.

**For the Council's data practices.** Accounts of officers who leave the Council should be deactivated rather than deleted, so that the decisions they made remain attributable. The database should be backed up on a schedule, and the backup should be stored outside the machine that runs the application. The uploads directory should be included in the backup, because the resolutions and e-signatures stored there are part of the record and cannot be reconstructed from the database.

**For the future developers of the system.** The enhancements in Section 6.3 should be pursued in order of their value to the Council. The first priority is document storage with versioning, because the tracked document is currently the one part of a DTN request that the system cannot show. The second is a self-service password recovery or institutional sign-in, which removes an administrative task that scales badly. The third is exportable reporting, which removes the last manual step in the weekly report. Adding multi-organisation support would make the system reusable by other councils, and it is the change that should be designed before it is built, because it affects every table that records a request. Any of these changes should be accompanied by a review of the permission matrix, since a new feature usually introduces a new rule.

**For future researchers and students.** The system should be evaluated with the officers who use it, using a recognised instrument such as a software quality or usability questionnaire, and the results should be used to improve the interface and the rules. Researchers may also study the effect of the system after a full academic year of use, for example by comparing the turnaround from filing to decision before and after its adoption, the number of requests returned for correction, and the completeness of the weekly attendance report. Finally, other student organisations and small offices that handle the same pattern, a request filed by one person and decided by another with a number and a record, may adapt the design of this system, including its permission model, its request-and-review structure, and its archive, as a starting point for their own internal mechanisms.

<div style="page-break-after: always;"></div>

# REFERENCES

Cashless transactions now dominate Philippine retail—BSP. (2025, July 7). *Manila Bulletin*. https://mb.com.ph/2025/07/07/cashless-transactions-now-dominate-philippine-retailbsp

CodeIgniter Foundation. (2026). *CodeIgniter 4 user guide*. https://codeigniter.com/user_guide/

Department of Trade and Industry. (n.d.). *2023 Philippine MSME statistics*. Retrieved November 27, 2026, from https://dti.gov.ph/businesses/msmes/msmeresources/msme-statistics

Oracle Corporation. (2026). *MySQL 8.0 reference manual*. https://dev.mysql.com/doc/

Republic Act No. 10173. (2012). *Data Privacy Act of 2012*. https://www.privacy.gov.ph/data-privacy-act/

Shelly, G. B., & Rosenblatt, H. J. (2012). *Systems analysis and design* (9th ed.). Course Technology, Cengage Learning.

Supreme Student Council. (2026). *SSC Document Tracking Number request form: Technical specification, A.Y. 2026–2027*. Batangas State University ARASOF-Nasugbu Campus.

<div style="page-break-after: always;"></div>

# Appendix – A List of Useful Websites

| Resource | Address |
|---|---|
| CodeIgniter 4 User Guide | https://codeigniter.com/user_guide/ |
| PHP Manual | https://www.php.net/manual/ |
| MySQL 8.0 Reference Manual | https://dev.mysql.com/doc/ |
| Apache HTTP Server Documentation | https://httpd.apache.org/docs/ |
| phpMyAdmin Documentation | https://docs.phpmyadmin.net/ |
| Bootstrap 5.3 Documentation | https://getbootstrap.com/docs/5.3/ |
| Font Awesome 6 Icons | https://fontawesome.com/icons |
| SheetJS Community Edition | https://docs.sheetjs.com/ |
| Visual Studio Code Documentation | https://code.visualstudio.com/docs |
| XAMPP (Apache Friends) | https://www.apachefriends.org/ |
| Git Documentation | https://git-scm.com/doc |
| National Privacy Commission | https://www.privacy.gov.ph/ |

# Appendix – B List of Useful Books

Elmasri, R., & Navathe, S. B. (2016). *Fundamentals of database systems* (7th ed.). Pearson.

Shelly, G. B., & Rosenblatt, H. J. (2012). *Systems analysis and design* (9th ed.). Course Technology, Cengage Learning.

Shelly, G. B., & Rosenblatt, H. J. *Systems analysis and design* (9th ed.). Chapter 6: Object Modeling.

# Appendix – C List of Resource Persons

**Table 7. List of Resource Persons**

| Name | Position | Organization | Contribution |
|---|---|---|---|
| [ADVISER NAME] | Council Adviser | SSC, Batangas State University ARASOF-Nasugbu Campus | Approved the project proposal, defined the oversight rules that the adviser and higher executives hold, and guided the development of the system and the documentation |
| [SECRETARY GENERAL NAME] | Secretary General | SSC, Batangas State University ARASOF-Nasugbu Campus | Provided the Document Tracking Number process, the twelve document types, the requestor classifications, and the remarks practice of the Secretariat |
| [FINANCE OFFICER NAME] | Finance Officer | SSC, Batangas State University ARASOF-Nasugbu Campus | Provided the fund request process, the review rules, and the figures that the Finance Committee checks before a release |
| [COMMITTEE HEAD NAME] | Committee Head | SSC, Batangas State University ARASOF-Nasugbu Campus | Provided the attendance and leave processes, and the weekly consolidation practice of the committees |
| [INSTRUCTOR NAME] | [COURSE CODE] Instructor | Batangas State University ARASOF-Nasugbu Campus | Guided the development of the system and the documentation |

# Appendix – D List of Other References

Department of Trade and Industry. (n.d.). *2023 Philippine MSME statistics*. Retrieved November 27, 2026, from https://dti.gov.ph/businesses/msmes/msmeresources/msme-statistics

Cashless transactions now dominate Philippine retail—BSP. (2025, July 7). *Manila Bulletin*. https://mb.com.ph/2025/07/07/cashless-transactions-now-dominate-philippine-retailbsp

Republic Act No. 10173. (2012). *Data Privacy Act of 2012*. https://www.privacy.gov.ph/data-privacy-act/

Commission on Higher Education. (2017). *CHED Memorandum Order No. 63, series of 2017: Policies and guidelines on off-campus activities*. https://ched.gov.ph/

Interview with the adviser, the Secretariat, the Finance Committee, and committee members of the Supreme Student Council, Batangas State University ARASOF-Nasugbu Campus, on the current document tracking, attendance, leave, and fund request processes.

Supreme Student Council. (2026). *SSC Document Tracking Number request form: Technical specification, A.Y. 2026–2027*. Batangas State University ARASOF-Nasugbu Campus.

<div style="page-break-after: always;"></div>

# Appendix – E User's Manual

## 1. Officer Guide

### 1.1 Signing in

1. Open the DALUYAN website and select **Login** on the landing page.
2. Enter your institutional e-mail address or student number and your password, then submit.
3. The system opens the workspace that matches your role: the member workspace for officers, or the executive workspace for the adviser and the higher executives.
4. Repeated failed attempts are limited. If your account is blocked or you have forgotten your password, contact the Council administrator, who can reset the account.

### 1.2 Reading the directory

1. From the landing page, use **Leadership** to see the adviser and the higher executives, and **Directory** to see the ten committees.
2. Select a committee to read its officers, their positions, and their institutional e-mail addresses.

### 1.3 Filing a Document Tracking Number request

1. In the member workspace, open the DTN section and select **New request**.
2. Choose your classification (Executive Officers, College Governors, or Executive Committee) and then your position. The position list changes with your classification.
3. Choose the document type from the twelve official types, then enter the project title and the purpose of the request.
4. Read the data privacy notice and tick the consent checkbox. The form will not submit without it.
5. Submit the request. The system shows a request code and the status PENDING.
6. Return to the DTN list at any time to read the status. When the Secretariat releases the request, the assigned tracking number and its remarks appear in the record.

### 1.4 Logging attendance

1. Open the attendance section and choose the event or duty schedule.
2. Select yourself as the officer, choose the duty action, and enter the check-in and check-out times.
3. Submit the entry. An entry for yourself, when your assignment permits it, is recorded directly and the hours are computed.
4. To log attendance for a peer, select the peer as the officer. The entry becomes a request that the approving office must decide, and its status shows as pending until then.

### 1.5 Filing a leave of absence

1. Open the leave section and select **File leave**.
2. Choose the committee, then the start date, the end date, and the reason.
3. Submit the request. The status shows as pending until the reviewing office decides.
4. Read the decision and its remarks in the leave list once it is decided.

### 1.6 Submitting a fund request

1. Open the fund request section and select **New fund request**.
2. Enter the total amount, the event name, the complete event name, and the project head's name and position.
3. Attach the resolution file and the e-signature file in the accepted formats, and tick the privacy consent.
4. Submit the request. The confirmation page shows the request code, and the record appears in the committee's fund request list.

## 2. Reviewing Office Guide

### 2.1 Reading the queues

1. Sign in. The dashboard shows a counter for each queue that your office is responsible for.
2. Open a queue to read its pending items. A decided item leaves the queue and appears in the archive.

### 2.2 Reviewing a DTN request

1. Open the DTN queue and read the requestor, the classification, the position, the document type, the project title, and the purpose.
2. If the submission is complete, enter the tracking number, write the remarks in the Secretariat field, and release it. The system records the reviewer and the time, and issues the release notice.
3. If the submission is incomplete, reject it with a reason that the requestor can act on.

### 2.3 Deciding attendance entries

1. Open the attendance queue to see the entries that were raised for an officer by somebody else, with the officer who raised them.
2. Approve the entry to write it into the attendance record and compute its hours, or reject it with remarks so the officer knows why.

### 2.4 Deciding a leave

1. Open the leave queue and read the officer, the committee, the dates, and the reason.
2. Approve or reject the leave with remarks. The decision is recorded with your name and the time, and the request moves to the archive.

### 2.5 Reviewing a fund request

1. Open the fund request queue and read the amount, the activity, the project head, and the attached resolution and e-signature.
2. Release the request, or reject it with remarks, which are required for a rejection.
3. Check the notification state afterwards. If the notice failed to deliver, use the retry action.

### 2.6 Importing records from Excel

1. In the section you are working on, open the import action and download the template.
2. Fill in the template without changing its column headings, then select the file.
3. Read the preview. The importer reports the accepted rows and the rejected rows with the reason for each rejection before anything is written.
4. Confirm the import, then read the final report of the accepted and rejected rows.

## 3. Workspace Tabs

**Table 8. Member Workspace Tabs and Their Use**

| Tab | How to use it |
|---|---|
| Overview | Shows the officer's own summary: pending requests, recent activity, and the counters of the officer's office |
| Document tracking | Files a DTN request and follows its status, including the assigned number and the Secretariat's remarks |
| Attendance | Logs attendance for an event or duty schedule, and shows the officer's attendance history |
| Attendance report | Shows the consolidated weekly report and the committee report that the officer is permitted to see |
| Leave | Files a leave of absence and reads how it was decided |
| Fund request | Submits a fund request with its resolution and e-signature, and follows its decision |
| Committees | Shows the committee directory and the officer's own committee assignments |
| Mechanism tools | Opens the shared request dialog for quick filing of a DTN, attendance, leave, or fund request |

**Table 9. Executive Workspace Tabs and Their Use**

| Tab | How to use it |
|---|---|
| Overview | Shows the pending counters of every queue, the recent requests, and the Council summary |
| DTN requests | The Secretariat's queue: review a request, assign and release the tracking number, write remarks, or reject |
| Approvals | The attendance queue: approve or reject entries raised for another officer |
| Attendance | Event schedules and the attendance records, with the computed hours |
| Events | Creates, edits, and imports event schedules, and assigns officers to an event |
| Reports | The consolidated weekly attendance report and the per-committee reports |
| Leave of absence | The leave queue: approve or reject a leave with remarks |
| Fund requests | The Finance Committee's queue: release or reject with remarks, and read the totals |
| Committees | The officer directory and the account activation state |
| Records | The per-officer and per-committee records |
| Archive | The decided DTN, leave, and fund requests with their reviewers and remarks |

<div style="page-break-after: always;"></div>

# Appendix – F Screen Shots

**Table 10. List of Screenshots**

| No. | Screen | What to show |
|---|---|---|
| 1 | Landing page | Hero, the adviser and higher executives, and the committee directory, with the Login button |
| 2 | Login | The sign-in form and the error state for a failed attempt |
| 3 | Officer — Overview | Pending counters, the recent activity, and the officer's committee assignments |
| 4 | Officer — DTN request form | The classification and position fields, the twelve document types, and the privacy consent |
| 5 | Officer — DTN list | The request code, the status, and the released tracking number with remarks |
| 6 | Officer — Attendance | The event picker, the duty action, the times, and the computed hours |
| 7 | Officer — Attendance entry request | An entry raised for a peer, showing its pending approval state |
| 8 | Officer — Leave form | The date range, the committee, and the reason |
| 9 | Officer — Fund request form | The amount, the project head, the resolution and e-signature uploads, and the consent |
| 10 | Officer — Fund request confirmation | The request code and the submission summary |
| 11 | Executive — Overview | The queues with their pending counters |
| 12 | Executive — DTN review | A pending request with the tracking number field and the Secretariat remarks |
| 13 | Executive — Attendance approval | The entry requests awaiting approval, with the officer who raised them |
| 14 | Executive — Leave review | A pending leave with the decision form and remarks |
| 15 | Executive — Fund request queue | The totals and a pending request with its attachments |
| 16 | Executive — Events | The event schedule with the assigned officers |
| 17 | Executive — Reports | The consolidated weekly attendance report |
| 18 | Executive — Committees and activation | The officer directory with the activation state |
| 19 | Executive — Archive | The decided requests with their reviewers and remarks |
| 20 | Import preview | The accepted and rejected rows of an Excel import, with the reason for each rejection |

# Appendix – G Documentation: Manuscript (softcopy)

**Table 11. Manuscript Softcopy Details**

| Item | Description |
|---|---|
| File name | DALUYAN_SAD_Final_Documentation_2026.docx and DALUYAN_SAD_Final_Documentation_2026.pdf |
| Contents | Sections 1 to 9, References, and Appendices A to J of the SAD Final Documentation |
| Prepared by | [PROJECT LEADER NAME], [MEMBER 2 NAME], and [MEMBER 3 NAME], [SECTION] |
| Submitted to | [INSTRUCTOR NAME], [COURSE CODE] Instructor, Batangas State University ARASOF-Nasugbu Campus |
| Date Submitted | December 6, 2026 |

# Appendix – H Documentation: System (softcopy)

**Table 12. System Softcopy Details**

| Folder / File | Description |
|---|---|
| `public/index.php`, `.htaccess` | Entry point and URL rewriting of the application; the only directory exposed by the web server |
| `app/Config/Routes.php`, `app/Config/Filters.php` | Route declarations for the public pages, the member dashboard, the executive workspace, and the JSON API, and the guest, auth, and executive filters |
| `app/Config/Database.php` | Database connection, read from the process environment rather than from the repository |
| `app/Controllers/` | Home, Auth, Dashboard, Executive, FundRequests, and Api controllers |
| `app/Filters/` | GuestFilter, AuthFilter, and ExecutiveFilter |
| `app/Views/layouts/` | The dashboard layout and the main layout |
| `app/Views/executive/` | The executive tabs: dashboard, dtn, approvals, attendance, events, leave, fund requests, committees, records, archive |
| `app/Views/pages/` | The landing page, the login page, the member dashboard, the council services page, and the fund request pages |
| `app/Views/partials/` | The shared request dialog and its styles |
| `public/assets/js/` | The shared request dialog script, the attendance script, and the committees script |
| `public/assets/css/brand.css` | The design system used by the public page and both workspaces |
| `database.php` | The shared helper layer: session bootstrap, sign-in, permission resolution, workspace scope, request counters, notifications, and imports |
| `schema.sql`, `daluyan_uim.sql` | Schema and data for a fresh installation: tables, committees, roles, permissions, and the officer directory |
| `migrations/` | The incremental SQL migrations, applied once in filename order |
| `app/Database/Migrations/` | The CodeIgniter 4 migrations covering the fund request and leave review changes for `php spark migrate` deployments |
| `writable/uploads/` | The resolution and e-signature files attached to fund requests |
| `README.md` | Requirements, database setup, deployment, and the migration order |

<div style="page-break-after: always;"></div>

# Appendix – I Sample Source Codes

## 1. Routes (`app/Config/Routes.php`)

```php
// Public pages
$routes->get('/', 'Home::index', ['filter' => 'guest']);
$routes->get('login', 'Auth::loginPage', ['filter' => 'guest']);
$routes->post('login', 'Auth::login');
$routes->post('logout', 'Auth::logout');

// Member dashboard — requires auth
$routes->get('my-dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Executive dashboard — requires executive or adviser role
$routes->group('executive', ['filter' => 'executive'], function ($routes) {
    $routes->get('dashboard',  'Executive::dashboard');
    $routes->get('dtn',        'Executive::dtn');
    $routes->get('approvals',  'Executive::approvals');
    $routes->get('leave',      'Executive::leave');
    $routes->post('leave/(:num)/review', 'Executive::leaveReview/$1');
    $routes->get('archive',    'Executive::archive');
    $routes->get('fund-requests', 'FundRequests::index');
    $routes->post('fund-requests/(:num)/review', 'FundRequests::review/$1');
});
```

## 2. Permission resolution (`database.php`)

```php
function daluyan_user_can(array $user, string $permission): bool
{
    // Advisers and higher executives approve across the whole council; their
    // oversight role outranks the per-role matrix for review actions.
    if (daluyan_is_oversight_user($user) && daluyan_is_approval_permission($permission)) {
        return true;
    }

    // The permission matrix is small and read on almost every request, so load
    // it once per role instead of once per check.
    static $permissions = [];
    $role = (string) $user['role'];
    if (!isset($permissions[$role])) {
        $statement = daluyan_db()->prepare(
            'SELECT permission_key FROM role_permissions WHERE role_key = :role_key'
        );
        $statement->execute(['role_key' => $role]);
        $permissions[$role] = array_column($statement->fetchAll(), 'permission_key');
    }

    return in_array($permission, $permissions[$role], true);
}

function daluyan_user_has_assignment(array $user, string $committee): bool
{
    return in_array($committee, $user['assignments'] ?? [], true);
}
```

## 3. Committee scope of a request (`database.php`)

```php
function daluyan_request_in_scope(array $user, ?string $committeeKey): bool
{
    if (daluyan_is_oversight_user($user)) {
        return true;
    }

    $assignments = $user['assignments'] ?? [];

    return $committeeKey !== null && in_array($committeeKey, $assignments, true);
}
```

## 4. Fund request decision (`app/Controllers/FundRequests.php`)

```php
if (!in_array($decision, ['released', 'rejected'], true)
    || ($decision === 'rejected' && $remarks === '')
    || mb_strlen($remarks) > 4000) {
    // Rejected decisions must explain themselves; the requestor has no other
    // record of why the amount was not released.
    return $this->error('The decision or the remarks are not valid.');
}

$update = $this->db->prepare(
    'UPDATE fund_requests
        SET status = :status,
            review_remarks = :remarks,
            reviewed_by = :reviewer,
            reviewed_at = NOW(),
            notification_email_status = \'pending\'
      WHERE id = :id AND status = \'pending\''
);
$update->execute([
    'status'   => $decision,
    'remarks'  => $remarks,
    'reviewer' => $reviewerId,
    'id'       => $id,
]);
```

## 5. Migration adding the leave review decision (`migrations/2026-12-06-leave-review.sql`)

```sql
ALTER TABLE leave_requests
    ADD COLUMN reviewed_by INT NULL AFTER submitted_by,
    ADD COLUMN reviewed_at DATETIME NULL AFTER reviewed_by,
    ADD COLUMN review_remarks TEXT NULL AFTER reviewed_at;

INSERT INTO permissions (permission_key, description) VALUES
    ('leave.review', 'Approve or reject leave requests across all committees'),
    ('leave.review_committee', 'Approve or reject leave requests filed under assigned committees')
ON DUPLICATE KEY UPDATE description = VALUES(description);
```

## 6. Outcome of a decision on the same record (`app/Views/executive/leave.php`)

```php
<?php if ($request['status'] === 'approved'): ?>
    <span class="status-chip is-approved">Approved</span>
<?php elseif ($request['status'] === 'rejected'): ?>
    <span class="status-chip is-rejected">Rejected</span>
<?php else: ?>
    <span class="status-chip is-pending">Pending</span>
<?php endif; ?>

<p class="record-meta">
    Decided by <?= esc($request['reviewer_name'] ?? '—') ?>
    on <?= esc($request['reviewed_at'] ?? '—') ?>
</p>
<?php if (($request['review_remarks'] ?? '') !== ''): ?>
    <p class="record-remarks"><?= esc($request['review_remarks']) ?></p>
<?php endif; ?>
```

<div style="page-break-after: always;"></div>

# Appendix – J Technical Curriculum Vitae

**[PROJECT LEADER NAME]**
[Address]
[Email address]
Bachelor of Science in Information Technology
[Contact number]

**PERSONAL INFORMATION**

Place of Birth : [Place]
Sex : [Sex]
Age : [Age]
Religion : [Religion]
Civil Status : [Civil Status]
Citizenship : Filipino

**TECHNICAL SKILLS**

Programming Languages : PHP, JavaScript, SQL, Python
Web Development : HTML5, CSS3, Bootstrap, CodeIgniter 4
Database Management : MySQL, phpMyAdmin, XAMPP
Tools & Software : Visual Studio Code, Git/GitHub, MS Office

**EDUCATIONAL BACKGROUND**

Elementary : [School], [Address], [Years]
Junior High School : [School], [Address], [Years]
Senior High School : [School], [Address], [Years]
College : Batangas State University ARASOF – Nasugbu, Bucana, Nasugbu, Batangas (2024 – Present)

---

**[MEMBER 2 NAME]**
[Address]
[Email address]
Bachelor of Science in Information Technology
[Contact number]

**PERSONAL INFORMATION**

Place of Birth : [Place]
Sex : [Sex]
Age : [Age]
Religion : [Religion]
Civil Status : [Civil Status]
Citizenship : Filipino

**TECHNICAL SKILLS**

Programming Languages : PHP, JavaScript, SQL
Web Development : HTML5, CSS3, Bootstrap, CodeIgniter 4
Database Management : MySQL, phpMyAdmin, XAMPP
Tools & Software : Visual Studio Code, Git/GitHub, MS Office

**EDUCATIONAL BACKGROUND**

Elementary : [School], [Address], [Years]
Junior High School : [School], [Address], [Years]
Senior High School : [School], [Address], [Years]
College : Batangas State University ARASOF – Nasugbu, Bucana, Nasugbu, Batangas (2024 – Present)

---

**[MEMBER 3 NAME]**
[Address]
[Email address]
Bachelor of Science in Information Technology
[Contact number]

**PERSONAL INFORMATION**

Place of Birth : [Place]
Sex : [Sex]
Age : [Age]
Religion : [Religion]
Civil Status : [Civil Status]
Citizenship : Filipino

**TECHNICAL SKILLS**

Programming Languages : PHP, JavaScript, SQL
Web Development : HTML5, CSS3, Bootstrap, CodeIgniter 4
Database Management : MySQL, phpMyAdmin, XAMPP
Tools & Software : Visual Studio Code, Git/GitHub, MS Office

**EDUCATIONAL BACKGROUND**

Elementary : [School], [Address], [Years]
Junior High School : [School], [Address], [Years]
Senior High School : [School], [Address], [Years]
College : Batangas State University ARASOF – Nasugbu, Bucana, Nasugbu, Batangas (2024 – Present)
