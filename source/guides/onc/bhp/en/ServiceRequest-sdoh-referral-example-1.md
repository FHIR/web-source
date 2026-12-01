# Resource sdoh-referral-example-1 (ServiceRequest)



## Resource Content

```json
{
  "resourceType" : "ServiceRequest",
  "id" : "sdoh-referral-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/sdoh-clinicalcare/StructureDefinition/SDOHCC-ServiceRequest"]
  },
  "status" : "completed",
  "intent" : "order",
  "category" : [{
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "410606002",
      "display" : "Social service procedure"
    }]
  },
  {
    "coding" : [{
      "system" : "http://hl7.org/fhir/us/sdoh-clinicalcare/CodeSystem/SDOHCC-CodeSystemTemporaryCodes",
      "code" : "social-connection",
      "display" : "Social Connection"
    }]
  }],
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "461481000124109",
      "display" : "Referral to peer support (procedure)"
    }]
  },
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "reasonReference" : [{
    "reference" : "Condition/depression-condition-example-1"
  }]
}

```
