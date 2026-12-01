# Resource usual-work-example-1 (Observation)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "usual-work-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-occupation"]
  },
  "status" : "final",
  "code" : {
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "11341-5",
      "display" : "History of Occupation"
    }]
  },
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "effectivePeriod" : {
    "start" : "2018-03-01"
  },
  "performer" : [{
    "reference" : "Practitioner/mental-health-provider-example-1",
    "display" : "Dr. Lazslo Cravensworth"
  }],
  "valueCodeableConcept" : {
    "coding" : [{
      "system" : "urn:oid:2.16.840.1.114222.4.5.327",
      "code" : "45-2092.02.015820",
      "display" : "Farm Worker [Farmworkers and Laborers, Crop]"
    }]
  }
}

```
