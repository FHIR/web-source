# package:fhir.onc.bhp@0.2.0 | example-pregnancy-status-example-1 - FHIR R4

## Example Observation: pregnancy-status-example

{

"
resourceType
"
: 
"
Observation
"
,

"
id
"
: 
"
pregnancy-status-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-pregnancystatus|6.1.0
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
http://terminology.hl7.org/CodeSystem/observation-category
"
,

"
code
"
: 
"
social-history
"
,

"
display
"
: 
"
Social History
"

}

]
,

"
text
"
: 
"
Social History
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
82810-3
"
,

"
display
"
: 
"
Pregnancy status
"

}

]
,

"
text
"
: 
"
Pregnancy Status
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
2024-02-01T10:39:52Z
"
,

"
performer
"
: 
[

{

"
reference
"
: 
"
Practitioner/pcp-provider-example-1
"
,

"
display
"
: 
"
Dr. Doc Family
"

}

]
,

"
valueCodeableConcept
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
http://snomed.info/sct
"
,

"
version
"
: 
"
http://snomed.info/sct/731000124108
"
,

"
code
"
: 
"
60001007
"
,

"
display
"
: 
"
Not pregnant (finding)
"

}

]
,

"
text
"
: 
"
Not pregnant
"

}

}

<
Observation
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
pregnancy-status-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-pregnancystatus|6.1.0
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
http://terminology.hl7.org/CodeSystem/observation-category
"
 />

<
code
value
=
"
social-history
"
 />

<
display
value
=
"
Social History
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
Social History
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
82810-3
"
 />

<
display
value
=
"
Pregnancy status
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
Pregnancy Status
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
2024-02-01T10:39:52Z
"
 />

<
performer
>

<
reference
value
=
"
Practitioner/pcp-provider-example-1
"
 />

<
display
value
=
"
Dr. Doc Family
"
 />

</
performer
>

<
valueCodeableConcept
>

<
coding
>

<
system
value
=
"
http://snomed.info/sct
"
 />

<
version
value
=
"
http://snomed.info/sct/731000124108
"
 />

<
code
value
=
"
60001007
"
 />

<
display
value
=
"
Not pregnant (finding)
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
Not pregnant
"
 />

</
valueCodeableConcept
>

</
Observation
>


| | |
| :--- | :--- |
| Observation.id[0] | pregnancy-status-example-1 |
| Observation.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-pregnancystatus|6.1.0 |
| Observation.status[0] | final |
| Observation.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/observation-category |
| Observation.category[0].coding[0].code[0] | social-history |
| Observation.category[0].coding[0].display[0] | Social History |
| Observation.category[0].text[0] | Social History |
| Observation.code[0].coding[0].system[0] | http://loinc.org |
| Observation.code[0].coding[0].code[0] | 82810-3 |
| Observation.code[0].coding[0].display[0] | Pregnancy status |
| Observation.code[0].text[0] | Pregnancy Status |
| Observation.subject[0].reference[0] | Patient/bh-patient-example |
| Observation.subject[0].display[0] | James Wolff |
| Observation.effective[0] | 2024-02-01T10:39:52Z |
| Observation.performer[0].reference[0] | Practitioner/pcp-provider-example-1 |
| Observation.performer[0].display[0] | Dr. Doc Family |
| Observation.value[0].coding[0].system[0] | http://snomed.info/sct |
| Observation.value[0].coding[0].version[0] | http://snomed.info/sct/731000124108 |
| Observation.value[0].coding[0].code[0] | 60001007 |
| Observation.value[0].coding[0].display[0] | Not pregnant (finding) |
| Observation.value[0].text[0] | Not pregnant |

