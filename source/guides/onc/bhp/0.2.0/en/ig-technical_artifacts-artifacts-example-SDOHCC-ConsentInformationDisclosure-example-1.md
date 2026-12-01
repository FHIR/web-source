# package:fhir.onc.bhp@0.2.0 | example-SDOHCC-ConsentInformationDisclosure-example-1 - FHIR R4

## Example Consent: SDOHCC-ConsentInformationDisclosure-example

{

"
[resourceType](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.resourceType)
"
: 
"
Consent
"
,

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.id)
"
: 
"
SDOHCC-ConsentInformationDisclosure-example-1
"
,

"
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.meta)
"
: 
{

"
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.meta.profile)
"
: 
[

"
http://hl7.org/fhir/us/sdoh-clinicalcare/StructureDefinition/SDOHCC-Consent
"

]

}
,

"
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.status)
"
: 
"
active
"
,

"
[scope](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.scope)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.scope.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.scope.coding.system)
"
: 
"
http://terminology.hl7.org/CodeSystem/consentscope
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.scope.coding.code)
"
: 
"
patient-privacy
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.scope.coding.display)
"
: 
"
Privacy Consent
"

}

]

}
,

"
[category](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.category)
"
: 
[

{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.category.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.category.coding.system)
"
: 
"
http://terminology.hl7.org/CodeSystem/v3-ActCode
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.category.coding.code)
"
: 
"
IDSCL
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.category.coding.display)
"
: 
"
information disclosure
"

}

]

}

]
,

"
[patient](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.patient)
"
: 
{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.patient.reference)
"
: 
"
Patient/bh-patient-example
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.patient.display)
"
: 
"
James Wolff
"

}
,

"
[dateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.dateTime)
"
: 
"
2024-02-01
"
,

"
[organization](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.organization)
"
: 
[

{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.organization.reference)
"
: 
"
Organization/mh-provider-example-1
"

}

]
,

"
[sourceAttachment](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.sourceAttachment)
"
: 
{

"
[contentType](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.sourceAttachment.contentType)
"
: 
"
text/plain
"
,

"
[data](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.sourceAttachment.data)
"
: 
"
Tm8gYWN0aXZpdHkgcmVzdHJpY3Rpb24sIHJlZ3VsYXIgZGlldCwgZm9sbG93IHVwIGluIHR3byB0byB0aHJlZSB3ZWVrcyB3aXRoIHByaW1hcnkgY2FyZSBwcm92aWRlci4=
"

}
,

"
[policyRule](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.policyRule)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.policyRule.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.policyRule.coding.system)
"
: 
"
http://terminology.hl7.org/CodeSystem/consentpolicycodes
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.policyRule.coding.code)
"
: 
"
hipaa-auth
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.policyRule.coding.display)
"
: 
"
HIPAA Authorization
"

}

]

}

}

<
[Consent](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent)
xmlns
=
"
http://hl7.org/fhir
"
>

<
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.id)
value
=
"
SDOHCC-ConsentInformationDisclosure-example-1
"
 />

<
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.meta)
>

<
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.meta.profile)
value
=
"
http://hl7.org/fhir/us/sdoh-clinicalcare/StructureDefinition/SDOHCC-Consent
"
 />

</
meta
>

<
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.status)
value
=
"
active
"
 />

<
[scope](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.scope)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.scope.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.scope.coding.system)
value
=
"
http://terminology.hl7.org/CodeSystem/consentscope
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.scope.coding.code)
value
=
"
patient-privacy
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.scope.coding.display)
value
=
"
Privacy Consent
"
 />

</
coding
>

</
scope
>

<
[category](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.category)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.category.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.category.coding.system)
value
=
"
http://terminology.hl7.org/CodeSystem/v3-ActCode
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.category.coding.code)
value
=
"
IDSCL
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.category.coding.display)
value
=
"
information disclosure
"
 />

</
coding
>

</
category
>

<
[patient](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.patient)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.patient.reference)
value
=
"
Patient/bh-patient-example
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.patient.display)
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
[dateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.dateTime)
value
=
"
2024-02-01
"
 />

<
[organization](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.organization)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.organization.reference)
value
=
"
Organization/mh-provider-example-1
"
 />

</
organization
>

<
[sourceAttachment](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.source)
>

<
[contentType](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.source.contentType)
value
=
"
text/plain
"
 />

<
[data](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.source.data)
value
=
"
Tm8gYWN0aXZpdHkgcmVzdHJpY3Rpb24sIHJlZ3VsYXIgZGlldCwgZm9sbG93IHVwIGluIHR3byB0byB0aHJlZSB3ZWVrcyB3aXRoIHByaW1hcnkgY2FyZSBwcm92aWRlci4=
"
 />

</
sourceAttachment
>

<
[policyRule](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.policyRule)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.policyRule.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.policyRule.coding.system)
value
=
"
http://terminology.hl7.org/CodeSystem/consentpolicycodes
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.policyRule.coding.code)
value
=
"
hipaa-auth
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.sdoh-clinicalcare@2.3.0&filepath=package/StructureDefinition-SDOHCC-Consent.json&tab=details#Consent.policyRule.coding.display)
value
=
"
HIPAA Authorization
"
 />

</
coding
>

</
policyRule
>

</
Consent
>


| | |
| :--- | :--- |
| Consent.id[0] | SDOHCC-ConsentInformationDisclosure-example-1 |
| Consent.meta[0].profile[0] | http://hl7.org/fhir/us/sdoh-clinicalcare/StructureDefinition/SDOHCC-Consent |
| Consent.status[0] | active |
| Consent.scope[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/consentscope |
| Consent.scope[0].coding[0].code[0] | patient-privacy |
| Consent.scope[0].coding[0].display[0] | Privacy Consent |
| Consent.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/v3-ActCode |
| Consent.category[0].coding[0].code[0] | IDSCL |
| Consent.category[0].coding[0].display[0] | information disclosure |
| Consent.patient[0].reference[0] | Patient/bh-patient-example |
| Consent.patient[0].display[0] | James Wolff |
| Consent.dateTime[0] | 2024-02-01 |
| Consent.organization[0].reference[0] | Organization/mh-provider-example-1 |
| Consent.source[0].contentType[0] | text/plain |
| Consent.source[0].data[0] | Tm8gYWN0aXZpdHkgcmVzdHJpY3Rpb24sIHJlZ3VsYXIgZGlldCwgZm9sbG93IHVwIGluIHR3byB0byB0aHJlZSB3ZWVrcyB3aXRoIHByaW1hcnkgY2FyZSBwcm92aWRlci4= |
| Consent.policyRule[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/consentpolicycodes |
| Consent.policyRule[0].coding[0].code[0] | hipaa-auth |
| Consent.policyRule[0].coding[0].display[0] | HIPAA Authorization |

