# package:fhir.onc.bhp@0.2.0 | example-penicillin-allergy-example-1 - FHIR R4

## Example AllergyIntolerance: penicillin-allergy-example

{

"
resourceType
"
: 
"
AllergyIntolerance
"
,

"
id
"
: 
"
penicillin-allergy-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-allergyintolerance|6.1.0
"

]

}
,

"
clinicalStatus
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
http://terminology.hl7.org/CodeSystem/allergyintolerance-clinical
"
,

"
code
"
: 
"
active
"

}

]

}
,

"
verificationStatus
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
http://terminology.hl7.org/CodeSystem/allergyintolerance-verification
"
,

"
code
"
: 
"
confirmed
"

}

]

}
,

"
category
"
: 
[

"
medication
"

]
,

"
criticality
"
: 
"
high
"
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
http://snomed.info/sct
"
,

"
code
"
: 
"
764146007
"
,

"
display
"
: 
"
Substance with penicillin structure (substance)
"

}

]
,

"
text
"
: 
"
Penicillin
"

}
,

"
patient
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
reaction
"
: 
[

{

"
manifestation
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
http://snomed.info/sct
"
,

"
code
"
: 
"
56018004
"
,

"
display
"
: 
"
Wheezing
"

}

]

}

]

}

]

}

<
AllergyIntolerance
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
penicillin-allergy-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-allergyintolerance|6.1.0
"
 />

</
meta
>

<
clinicalStatus
>

<
coding
>

<
system
value
=
"
http://terminology.hl7.org/CodeSystem/allergyintolerance-clinical
"
 />

<
code
value
=
"
active
"
 />

</
coding
>

</
clinicalStatus
>

<
verificationStatus
>

<
coding
>

<
system
value
=
"
http://terminology.hl7.org/CodeSystem/allergyintolerance-verification
"
 />

<
code
value
=
"
confirmed
"
 />

</
coding
>

</
verificationStatus
>

<
category
value
=
"
medication
"
 />

<
criticality
value
=
"
high
"
 />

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
http://snomed.info/sct
"
 />

<
code
value
=
"
764146007
"
 />

<
display
value
=
"
Substance with penicillin structure (substance)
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
Penicillin
"
 />

</
code
>

<
patient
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
patient
>

<
reaction
>

<
manifestation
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
code
value
=
"
56018004
"
 />

<
display
value
=
"
Wheezing
"
 />

</
coding
>

</
manifestation
>

</
reaction
>

</
AllergyIntolerance
>


| | |
| :--- | :--- |
| AllergyIntolerance.id[0] | penicillin-allergy-example-1 |
| AllergyIntolerance.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-allergyintolerance|6.1.0 |
| AllergyIntolerance.clinicalStatus[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/allergyintolerance-clinical |
| AllergyIntolerance.clinicalStatus[0].coding[0].code[0] | active |
| AllergyIntolerance.verificationStatus[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/allergyintolerance-verification |
| AllergyIntolerance.verificationStatus[0].coding[0].code[0] | confirmed |
| AllergyIntolerance.category[0] | medication |
| AllergyIntolerance.criticality[0] | high |
| AllergyIntolerance.code[0].coding[0].system[0] | http://snomed.info/sct |
| AllergyIntolerance.code[0].coding[0].code[0] | 764146007 |
| AllergyIntolerance.code[0].coding[0].display[0] | Substance with penicillin structure (substance) |
| AllergyIntolerance.code[0].text[0] | Penicillin |
| AllergyIntolerance.patient[0].reference[0] | Patient/bh-patient-example |
| AllergyIntolerance.patient[0].display[0] | James Wolff |
| AllergyIntolerance.reaction[0].manifestation[0].coding[0].system[0] | http://snomed.info/sct |
| AllergyIntolerance.reaction[0].manifestation[0].coding[0].code[0] | 56018004 |
| AllergyIntolerance.reaction[0].manifestation[0].coding[0].display[0] | Wheezing |

