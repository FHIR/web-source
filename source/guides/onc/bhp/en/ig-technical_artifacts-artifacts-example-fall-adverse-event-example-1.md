# package:fhir.onc.bhp@0.2.0 | example-fall-adverse-event-example-1 - FHIR R4

## Example AdverseEvent: fall-adverse-event-example

{

"
[resourceType](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.resourceType)
"
: 
"
AdverseEvent
"
,

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.id)
"
: 
"
fall-adverse-event-example-1
"
,

"
[actuality](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.actuality)
"
: 
"
actual
"
,

"
[event](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.event)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.event.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.event.coding.system)
"
: 
"
http://snomed.info/sct
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.event.coding.code)
"
: 
"
1912002
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.event.coding.display)
"
: 
"
Fall (event)
"

}

]
,

"
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.event.text)
"
: 
"
Fall
"

}
,

"
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.subject)
"
: 
{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.subject.reference)
"
: 
"
Patient/bh-patient-example
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.subject.display)
"
: 
"
James Wolff
"

}

}

<
[AdverseEvent](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent)
xmlns
=
"
http://hl7.org/fhir
"
>

<
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.id)
value
=
"
fall-adverse-event-example-1
"
 />

<
[actuality](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.actuality)
value
=
"
actual
"
 />

<
[event](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.event)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.event.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.event.coding.system)
value
=
"
http://snomed.info/sct
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.event.coding.code)
value
=
"
1912002
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.event.coding.display)
value
=
"
Fall (event)
"
 />

</
coding
>

<
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.event.text)
value
=
"
Fall
"
 />

</
event
>

<
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.subject)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.subject.reference)
value
=
"
Patient/bh-patient-example
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-AdverseEvent.json&tab=details#AdverseEvent.subject.display)
value
=
"
James Wolff
"
 />

</
subject
>

</
AdverseEvent
>


| | |
| :--- | :--- |
| AdverseEvent.id[0] | fall-adverse-event-example-1 |
| AdverseEvent.actuality[0] | actual |
| AdverseEvent.event[0].coding[0].system[0] | http://snomed.info/sct |
| AdverseEvent.event[0].coding[0].code[0] | 1912002 |
| AdverseEvent.event[0].coding[0].display[0] | Fall (event) |
| AdverseEvent.event[0].text[0] | Fall |
| AdverseEvent.subject[0].reference[0] | Patient/bh-patient-example |
| AdverseEvent.subject[0].display[0] | James Wolff |

