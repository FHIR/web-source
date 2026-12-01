# package:fhir.onc.bhp@0.2.0 | example-blood-pressure-example-1 - FHIR R4

## Example Observation: blood-pressure-example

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
blood-pressure-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-blood-pressure|6.1.0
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
vital-signs
"
,

"
display
"
: 
"
Vital Signs
"

}

]
,

"
text
"
: 
"
Vital Signs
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
85354-9
"
,

"
display
"
: 
"
Blood pressure panel with all children optional
"

}

]
,

"
text
"
: 
"
Blood pressure systolic and diastolic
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
2024-02-01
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
component
"
: 
[

{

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
8480-6
"
,

"
display
"
: 
"
Systolic blood pressure
"

}

]
,

"
text
"
: 
"
Systolic blood pressure
"

}
,

"
valueQuantity
"
: 
{

"
value
"
: 
157
,

"
unit
"
: 
"
mmHg
"
,

"
system
"
: 
"
http://unitsofmeasure.org
"
,

"
code
"
: 
"
mm[Hg]
"

}

}
,

{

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
8462-4
"
,

"
display
"
: 
"
Diastolic blood pressure
"

}

]
,

"
text
"
: 
"
Diastolic blood pressure
"

}
,

"
valueQuantity
"
: 
{

"
value
"
: 
92
,

"
unit
"
: 
"
mmHg
"
,

"
system
"
: 
"
http://unitsofmeasure.org
"
,

"
code
"
: 
"
mm[Hg]
"

}

}

]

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
blood-pressure-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-blood-pressure|6.1.0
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
vital-signs
"
 />

<
display
value
=
"
Vital Signs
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
Vital Signs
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
85354-9
"
 />

<
display
value
=
"
Blood pressure panel with all children optional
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
Blood pressure systolic and diastolic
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
2024-02-01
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
component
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
8480-6
"
 />

<
display
value
=
"
Systolic blood pressure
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
Systolic blood pressure
"
 />

</
code
>

<
valueQuantity
>

<
value
value
=
"
157
"
 />

<
unit
value
=
"
mmHg
"
 />

<
system
value
=
"
http://unitsofmeasure.org
"
 />

<
code
value
=
"
mm[Hg]
"
 />

</
valueQuantity
>

</
component
>

<
component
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
8462-4
"
 />

<
display
value
=
"
Diastolic blood pressure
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
Diastolic blood pressure
"
 />

</
code
>

<
valueQuantity
>

<
value
value
=
"
92
"
 />

<
unit
value
=
"
mmHg
"
 />

<
system
value
=
"
http://unitsofmeasure.org
"
 />

<
code
value
=
"
mm[Hg]
"
 />

</
valueQuantity
>

</
component
>

</
Observation
>


| | |
| :--- | :--- |
| Observation.id[0] | blood-pressure-example-1 |
| Observation.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-blood-pressure|6.1.0 |
| Observation.status[0] | final |
| Observation.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/observation-category |
| Observation.category[0].coding[0].code[0] | vital-signs |
| Observation.category[0].coding[0].display[0] | Vital Signs |
| Observation.category[0].text[0] | Vital Signs |
| Observation.code[0].coding[0].system[0] | http://loinc.org |
| Observation.code[0].coding[0].code[0] | 85354-9 |
| Observation.code[0].coding[0].display[0] | Blood pressure panel with all children optional |
| Observation.code[0].text[0] | Blood pressure systolic and diastolic |
| Observation.subject[0].reference[0] | Patient/bh-patient-example |
| Observation.subject[0].display[0] | James Wolff |
| Observation.effective[0] | 2024-02-01 |
| Observation.performer[0].reference[0] | Practitioner/pcp-provider-example-1 |
| Observation.performer[0].display[0] | Dr. Doc Family |
| Observation.component[0].code[0].coding[0].system[0] | http://loinc.org |
| Observation.component[0].code[0].coding[0].code[0] | 8480-6 |
| Observation.component[0].code[0].coding[0].display[0] | Systolic blood pressure |
| Observation.component[0].code[0].text[0] | Systolic blood pressure |
| Observation.component[0].value[0].value[0] | 157 |
| Observation.component[0].value[0].unit[0] | mmHg |
| Observation.component[0].value[0].system[0] | http://unitsofmeasure.org |
| Observation.component[0].value[0].code[0] | mm[Hg] |
| Observation.component[1].code[0].coding[0].system[0] | http://loinc.org |
| Observation.component[1].code[0].coding[0].code[0] | 8462-4 |
| Observation.component[1].code[0].coding[0].display[0] | Diastolic blood pressure |
| Observation.component[1].code[0].text[0] | Diastolic blood pressure |
| Observation.component[1].value[0].value[0] | 92 |
| Observation.component[1].value[0].unit[0] | mmHg |
| Observation.component[1].value[0].system[0] | http://unitsofmeasure.org |
| Observation.component[1].value[0].code[0] | mm[Hg] |

