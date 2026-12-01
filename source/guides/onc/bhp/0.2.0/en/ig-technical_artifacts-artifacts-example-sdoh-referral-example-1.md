# package:fhir.onc.bhp@0.2.0 | example-sdoh-referral-example-1 - FHIR R4

## Example ServiceRequest: sdoh-referral-example

{

"
[resourceType](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.resourceType)
"
: 
"
ServiceRequest
"
,

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.id)
"
: 
"
sdoh-referral-example-1
"
,

"
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.meta)
"
: 
{

"
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.meta.profile)
"
: 
[

"
http://hl7.org/fhir/us/sdoh-clinicalcare/StructureDefinition/SDOHCC-ServiceRequest
"

]

}
,

"
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.status)
"
: 
"
completed
"
,

"
[intent](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.intent)
"
: 
"
order
"
,

"
[category](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category)
"
: 
[

{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding.system)
"
: 
"
http://snomed.info/sct
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding.code)
"
: 
"
410606002
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding.display)
"
: 
"
Social service procedure
"

}

]

}
,

{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding.system)
"
: 
"
http://hl7.org/fhir/us/sdoh-clinicalcare/CodeSystem/SDOHCC-CodeSystemTemporaryCodes
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding.code)
"
: 
"
social-connection
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding.display)
"
: 
"
Social Connection
"

}

]

}

]
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.code)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.code.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.code.coding.system)
"
: 
"
http://snomed.info/sct
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.code.coding.code)
"
: 
"
461481000124109
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.code.coding.display)
"
: 
"
Referral to peer support (procedure)
"

}

]

}
,

"
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.subject)
"
: 
{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.subject.reference)
"
: 
"
Patient/bh-patient-example
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.subject.display)
"
: 
"
James Wolff
"

}
,

"
[reasonReference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.reasonReference)
"
: 
[

{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.reasonReference.reference)
"
: 
"
Condition/depression-condition-example-1
"

}

]

}

<
[ServiceRequest](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest)
xmlns
=
"
http://hl7.org/fhir
"
>

<
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.id)
value
=
"
sdoh-referral-example-1
"
 />

<
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.meta)
>

<
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.meta.profile)
value
=
"
http://hl7.org/fhir/us/sdoh-clinicalcare/StructureDefinition/SDOHCC-ServiceRequest
"
 />

</
meta
>

<
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.status)
value
=
"
completed
"
 />

<
[intent](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.intent)
value
=
"
order
"
 />

<
[category](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding.system)
value
=
"
http://snomed.info/sct
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding.code)
value
=
"
410606002
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding.display)
value
=
"
Social service procedure
"
 />

</
coding
>

</
category
>

<
[category](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding.system)
value
=
"
http://hl7.org/fhir/us/sdoh-clinicalcare/CodeSystem/SDOHCC-CodeSystemTemporaryCodes
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding.code)
value
=
"
social-connection
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.category.coding.display)
value
=
"
Social Connection
"
 />

</
coding
>

</
category
>

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.code)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.code.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.code.coding.system)
value
=
"
http://snomed.info/sct
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.code.coding.code)
value
=
"
461481000124109
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.code.coding.display)
value
=
"
Referral to peer support (procedure)
"
 />

</
coding
>

</
code
>

<
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.subject)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.subject.reference)
value
=
"
Patient/bh-patient-example
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.subject.display)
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
[reasonReference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.reasonReference)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-ServiceRequest.json&tab=details#ServiceRequest.reasonReference.reference)
value
=
"
Condition/depression-condition-example-1
"
 />

</
reasonReference
>

</
ServiceRequest
>


| | |
| :--- | :--- |
| ServiceRequest.id[0] | sdoh-referral-example-1 |
| ServiceRequest.meta[0].profile[0] | http://hl7.org/fhir/us/sdoh-clinicalcare/StructureDefinition/SDOHCC-ServiceRequest |
| ServiceRequest.status[0] | completed |
| ServiceRequest.intent[0] | order |
| ServiceRequest.category[0].coding[0].system[0] | http://snomed.info/sct |
| ServiceRequest.category[0].coding[0].code[0] | 410606002 |
| ServiceRequest.category[0].coding[0].display[0] | Social service procedure |
| ServiceRequest.category[1].coding[0].system[0] | http://hl7.org/fhir/us/sdoh-clinicalcare/CodeSystem/SDOHCC-CodeSystemTemporaryCodes |
| ServiceRequest.category[1].coding[0].code[0] | social-connection |
| ServiceRequest.category[1].coding[0].display[0] | Social Connection |
| ServiceRequest.code[0].coding[0].system[0] | http://snomed.info/sct |
| ServiceRequest.code[0].coding[0].code[0] | 461481000124109 |
| ServiceRequest.code[0].coding[0].display[0] | Referral to peer support (procedure) |
| ServiceRequest.subject[0].reference[0] | Patient/bh-patient-example |
| ServiceRequest.subject[0].display[0] | James Wolff |
| ServiceRequest.reasonReference[0].reference[0] | Condition/depression-condition-example-1 |

