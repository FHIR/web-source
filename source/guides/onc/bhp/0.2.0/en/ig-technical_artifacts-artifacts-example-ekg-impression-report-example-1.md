# package:fhir.onc.bhp@0.2.0 | example-ekg-impression-report-example-1 - FHIR R4

## Example DiagnosticReport: ekg-impression-report-example

{

"
resourceType
"
: 
"
DiagnosticReport
"
,

"
id
"
: 
"
ekg-impression-report-example-1
"
,

"
meta
"
: 
{

"
profile
"
: 
[

"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-diagnosticreport-note|6.1.0
"

]

}
,

"
status
"
: 
"
final
"
,

"
category
"
: 
[

{

"
coding
"
: 
[

{

"
system
"
: 
"
http://loinc.org
"
,

"
code
"
: 
"
LP29708-2
"
,

"
display
"
: 
"
Cardiology
"

}

]
,

"
text
"
: 
"
Cardiology
"

}

]
,

"
code
"
: 
{

"
coding
"
: 
[

{

"
system
"
: 
"
http://loinc.org
"
,

"
code
"
: 
"
8601-7
"
,

"
display
"
: 
"
EKG Impression
"

}

]
,

"
text
"
: 
"
EKG Impression
"

}
,

"
subject
"
: 
{

"
reference
"
: 
"
Patient/bh-patient-example
"
,

"
display
"
: 
"
James Wolff
"

}
,

"
effectiveDateTime
"
: 
"
2024-01-02T03:30:46+00:00
"
,

"
result
"
: 
[

{

"
reference
"
: 
"
Observation/ekg-observation-example-1
"

}

]

}

<
DiagnosticReport
xmlns
=
"
http://hl7.org/fhir
"
>

<
id
value
=
"
ekg-impression-report-example-1
"
 />

<
meta
>

<
profile
value
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-diagnosticreport-note|6.1.0
"
 />

</
meta
>

<
status
value
=
"
final
"
 />

<
category
>

<
coding
>

<
system
value
=
"
http://loinc.org
"
 />

<
code
value
=
"
LP29708-2
"
 />

<
display
value
=
"
Cardiology
"
 />

</
coding
>

<
text
value
=
"
Cardiology
"
 />

</
category
>

<
code
>

<
coding
>

<
system
value
=
"
http://loinc.org
"
 />

<
code
value
=
"
8601-7
"
 />

<
display
value
=
"
EKG Impression
"
 />

</
coding
>

<
text
value
=
"
EKG Impression
"
 />

</
code
>

<
subject
>

<
reference
value
=
"
Patient/bh-patient-example
"
 />

<
display
value
=
"
James Wolff
"
 />

</
subject
>

<
effectiveDateTime
value
=
"
2024-01-02T03:30:46+00:00
"
 />

<
result
>

<
reference
value
=
"
Observation/ekg-observation-example-1
"
 />

</
result
>

</
DiagnosticReport
>


| | |
| :--- | :--- |
| DiagnosticReport.id[0] | ekg-impression-report-example-1 |
| DiagnosticReport.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-diagnosticreport-note|6.1.0 |
| DiagnosticReport.status[0] | final |
| DiagnosticReport.category[0].coding[0].system[0] | http://loinc.org |
| DiagnosticReport.category[0].coding[0].code[0] | LP29708-2 |
| DiagnosticReport.category[0].coding[0].display[0] | Cardiology |
| DiagnosticReport.category[0].text[0] | Cardiology |
| DiagnosticReport.code[0].coding[0].system[0] | http://loinc.org |
| DiagnosticReport.code[0].coding[0].code[0] | 8601-7 |
| DiagnosticReport.code[0].coding[0].display[0] | EKG Impression |
| DiagnosticReport.code[0].text[0] | EKG Impression |
| DiagnosticReport.subject[0].reference[0] | Patient/bh-patient-example |
| DiagnosticReport.subject[0].display[0] | James Wolff |
| DiagnosticReport.effective[0] | 2024-01-02T03:30:46+00:00 |
| DiagnosticReport.result[0].reference[0] | Observation/ekg-observation-example-1 |

